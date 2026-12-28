<?php
/**
 * Propriedade do orçamento nas ações do frontend (approve/cancel) e no GET.
 *
 * Cobre o relato de IDOR: o nonce `lkn_wcip_quote_action` era genérico e não
 * havia checagem de dono, então um cliente com um orçamento próprio podia
 * aprovar/cancelar o orçamento de outro cliente trocando o `quote_id`.
 *
 * @package LknWc\WcInvoicePayment\Tests
 */

namespace LknWc\WcInvoicePayment\Tests;

use LknWc\WcInvoicePayment\Admin\WcPaymentInvoiceAdmin;
use LknWc\WcInvoicePayment\Includes\WcPaymentInvoiceQuote;
use WC_Order;

final class QuoteOwnershipSecurityTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();

		add_filter( 'wp_doing_ajax', '__return_true' );
		add_filter(
			'wp_die_ajax_handler',
			function () {
				return function () {
					throw new \WPDieException( 'ajax die' );
				};
			}
		);
		add_filter(
			'wp_die_handler',
			function () {
				return function ( $message = '' ) {
					throw new \WPDieException( (string) $message );
				};
			}
		);
		// `wp_safe_redirect()` + `exit` mataria o PHPUnit; o redirect vira exceção.
		add_filter(
			'wp_redirect',
			function ( $location ) {
				throw new \WPDieException( 'redirect:' . $location );
			}
		);
	}

	protected function tearDown(): void {
		remove_all_filters( 'wp_doing_ajax' );
		remove_all_filters( 'wp_die_ajax_handler' );
		remove_all_filters( 'wp_die_handler' );
		remove_all_filters( 'wp_redirect' );
		$_GET  = array();
		$_POST = array();
		parent::tearDown();
	}

	private function create_quote( int $customer_id, string $status ): WC_Order {
		return $this->create_order(
			array(),
			array(
				'customer_id' => $customer_id,
				'status'      => $status,
				'meta'        => array( 'lkn_is_quote' => 'yes' ),
			)
		);
	}

	/**
	 * Executa um handler AJAX de frontend e devolve o JSON decodificado.
	 *
	 * @param string               $method   Método do admin.
	 * @param string               $nonce    Nonce enviado em `nonce`.
	 * @param array<string, mixed> $post     Campos extras.
	 *
	 * @return array<string, mixed>|null
	 */
	private function call_frontend( string $method, string $nonce, array $post = array() ): ?array {
		$admin = new WcPaymentInvoiceAdmin( 'wc-invoice-payment', '2.14.2' );

		$_POST = array_merge(
			array(
				'nonce' => $nonce,
			),
			$post
		);

		ob_start();

		try {
			$admin->$method();
		} catch ( \WPDieException $e ) {
			// Encerramento esperado do wp_send_json_*.
		}

		$output = ob_get_clean();
		$_POST  = array();

		return json_decode( (string) $output, true );
	}

	/* --------------------------------------------------------------------- */
	/* Cliente não age em orçamento alheio                                    */
	/* --------------------------------------------------------------------- */

	public function test_customer_cannot_approve_other_customers_quote_with_own_nonce(): void {
		$victim   = self::factory()->user->create( array( 'role' => 'customer' ) );
		$attacker = self::factory()->user->create( array( 'role' => 'customer' ) );
		$quote    = $this->create_quote( $victim, 'quote-awaiting' );

		wp_set_current_user( $attacker );

		$response = $this->call_frontend(
			'ajax_approve_quote_frontend',
			wp_create_nonce( 'lkn_wcip_quote_action' ),
			array( 'quote_id' => $quote->get_id() )
		);

		$this->assertIsArray( $response );
		$this->assertFalse( $response['success'], 'Cliente não pode aprovar orçamento alheio.' );
		$this->assertSame( 'quote-awaiting', wc_get_order( $quote->get_id() )->get_status() );
	}

	public function test_customer_cannot_cancel_other_customers_quote_with_own_nonce(): void {
		$victim   = self::factory()->user->create( array( 'role' => 'customer' ) );
		$attacker = self::factory()->user->create( array( 'role' => 'customer' ) );
		$quote    = $this->create_quote( $victim, 'quote-awaiting' );

		wp_set_current_user( $attacker );

		$response = $this->call_frontend(
			'ajax_cancel_quote_frontend',
			wp_create_nonce( 'lkn_wcip_quote_action' ),
			array( 'quote_id' => $quote->get_id() )
		);

		$this->assertIsArray( $response );
		$this->assertFalse( $response['success'], 'Cliente não pode cancelar orçamento alheio.' );
		$this->assertSame( 'quote-awaiting', wc_get_order( $quote->get_id() )->get_status() );
	}

	public function test_customer_cannot_use_nonce_bound_to_own_quote_on_other_quote(): void {
		$victim   = self::factory()->user->create( array( 'role' => 'customer' ) );
		$attacker = self::factory()->user->create( array( 'role' => 'customer' ) );
		$own      = $this->create_quote( $attacker, 'quote-awaiting' );
		$quote    = $this->create_quote( $victim, 'quote-awaiting' );

		wp_set_current_user( $attacker );

		$response = $this->call_frontend(
			'ajax_approve_quote_frontend',
			wp_create_nonce( 'lkn_wcip_quote_action_' . $own->get_id() ),
			array( 'quote_id' => $quote->get_id() )
		);

		$this->assertIsArray( $response );
		$this->assertFalse( $response['success'], 'Nonce de um orçamento não vale para outro.' );
		$this->assertSame( 'quote-awaiting', wc_get_order( $quote->get_id() )->get_status() );
	}

	/* --------------------------------------------------------------------- */
	/* Dono consegue agir com nonce amarrado ao próprio orçamento             */
	/* --------------------------------------------------------------------- */

	public function test_customer_can_approve_own_quote_with_bound_nonce(): void {
		$customer = self::factory()->user->create( array( 'role' => 'customer' ) );
		$quote    = $this->create_quote( $customer, 'quote-awaiting' );

		wp_set_current_user( $customer );

		$response = $this->call_frontend(
			'ajax_approve_quote_frontend',
			wp_create_nonce( 'lkn_wcip_quote_action_' . $quote->get_id() ),
			array( 'quote_id' => $quote->get_id() )
		);

		$this->assertIsArray( $response );
		$this->assertTrue( $response['success'], 'Dono deve conseguir aprovar o próprio orçamento.' );
		$this->assertSame( 'quote-approved', wc_get_order( $quote->get_id() )->get_status() );
	}

	public function test_customer_can_cancel_own_awaiting_quote_with_bound_nonce(): void {
		$customer = self::factory()->user->create( array( 'role' => 'customer' ) );
		$quote    = $this->create_quote( $customer, 'quote-awaiting' );

		wp_set_current_user( $customer );

		$response = $this->call_frontend(
			'ajax_cancel_quote_frontend',
			wp_create_nonce( 'lkn_wcip_quote_action_' . $quote->get_id() ),
			array( 'quote_id' => $quote->get_id() )
		);

		$this->assertIsArray( $response );
		$this->assertTrue( $response['success'], 'Dono deve conseguir cancelar o próprio orçamento.' );
		$this->assertSame( 'quote-cancelled', wc_get_order( $quote->get_id() )->get_status() );
	}

	/* --------------------------------------------------------------------- */
	/* Cancelar não passa por cima do status                                  */
	/* --------------------------------------------------------------------- */

	public function test_customer_cannot_cancel_own_approved_quote(): void {
		$customer = self::factory()->user->create( array( 'role' => 'customer' ) );
		$quote    = $this->create_quote( $customer, 'quote-approved' );

		wp_set_current_user( $customer );

		$response = $this->call_frontend(
			'ajax_cancel_quote_frontend',
			wp_create_nonce( 'lkn_wcip_quote_action_' . $quote->get_id() ),
			array( 'quote_id' => $quote->get_id() )
		);

		$this->assertIsArray( $response );
		$this->assertFalse( $response['success'], 'Orçamento já aprovado não pode ser cancelado.' );
		$this->assertSame( 'quote-approved', wc_get_order( $quote->get_id() )->get_status() );
		$this->assertStringContainsString( 'status atual', (string) $response['data'] );
	}

	/* --------------------------------------------------------------------- */
	/* Orçamento de visitante exige a order key                               */
	/* --------------------------------------------------------------------- */

	public function test_guest_cannot_approve_quote_without_order_key(): void {
		$quote = $this->create_quote( 0, 'quote-awaiting' );

		wp_set_current_user( 0 );

		$response = $this->call_frontend(
			'ajax_approve_quote_frontend',
			wp_create_nonce( 'lkn_wcip_quote_action_' . $quote->get_id() ),
			array( 'quote_id' => $quote->get_id() )
		);

		$this->assertIsArray( $response );
		$this->assertFalse( $response['success'], 'Visitante sem a order key não aprova orçamento.' );
		$this->assertSame( 'quote-awaiting', wc_get_order( $quote->get_id() )->get_status() );
	}

	public function test_guest_can_approve_own_quote_with_order_key(): void {
		$quote = $this->create_quote( 0, 'quote-awaiting' );

		wp_set_current_user( 0 );

		$response = $this->call_frontend(
			'ajax_approve_quote_frontend',
			wp_create_nonce( 'lkn_wcip_quote_action_' . $quote->get_id() ),
			array(
				'quote_id'  => $quote->get_id(),
				'order_key' => $quote->get_order_key(),
			)
		);

		$this->assertIsArray( $response );
		$this->assertTrue( $response['success'], 'Visitante com a order key aprova o próprio orçamento.' );
		$this->assertSame( 'quote-approved', wc_get_order( $quote->get_id() )->get_status() );
	}

	/* --------------------------------------------------------------------- */
	/* Handler GET de aprovação também exige dono                             */
	/* --------------------------------------------------------------------- */

	public function test_get_handler_rejects_other_customers_quote(): void {
		$victim   = self::factory()->user->create( array( 'role' => 'customer' ) );
		$attacker = self::factory()->user->create( array( 'role' => 'customer' ) );
		$quote    = $this->create_quote( $victim, 'quote-awaiting' );

		wp_set_current_user( $attacker );

		// Nonce que o atacante tem direito (nonce genérico da própria página do seu
		// orçamento no código vulnerável) apontando para o orçamento da vítima.
		$_GET = array(
			'action'   => 'lkn_wcip_approve_quote',
			'quote_id' => $quote->get_id(),
			'_wpnonce' => wp_create_nonce( 'lkn_wcip_approve_quote' ),
		);

		$quote_handler = new WcPaymentInvoiceQuote();

		$threw = false;
		try {
			$quote_handler->handleQuoteApproval();
		} catch ( \WPDieException $e ) {
			$threw = true;
		}

		$this->assertTrue( $threw, 'Handler GET deve recusar orçamento alheio.' );
		$this->assertSame( 'quote-awaiting', wc_get_order( $quote->get_id() )->get_status() );
	}

	public function test_get_handler_approves_own_quote_with_bound_nonce(): void {
		$customer = self::factory()->user->create( array( 'role' => 'customer' ) );
		$quote    = $this->create_quote( $customer, 'quote-awaiting' );

		wp_set_current_user( $customer );

		$_GET = array(
			'action'   => 'lkn_wcip_approve_quote',
			'quote_id' => $quote->get_id(),
			'_wpnonce' => wp_create_nonce( 'lkn_wcip_approve_quote_' . $quote->get_id() ),
		);

		$quote_handler = new WcPaymentInvoiceQuote();

		try {
			$quote_handler->handleQuoteApproval();
		} catch ( \WPDieException $e ) {
			// O redirect vira exceção no teste; o status já foi alterado.
		}

		$this->assertSame( 'quote-approved', wc_get_order( $quote->get_id() )->get_status() );
	}
}
