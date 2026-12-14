<?php
/**
 * Segurança dos handlers AJAX de ações de orçamento no admin.
 *
 * Cobre o relato de acesso quebrado: um cliente comum com o nonce `wp_rest`
 * (exposto no checkout com pagamentos parciais) conseguia aprovar orçamento,
 * gerar fatura e alterar status de pedidos de outros clientes.
 *
 * @package LknWc\WcInvoicePayment\Tests
 */

namespace LknWc\WcInvoicePayment\Tests;

use LknWc\WcInvoicePayment\Admin\WcPaymentInvoiceAdmin;
use WC_Order;

final class QuoteAjaxSecurityTest extends TestCase {

	private const QUOTE_NONCE = 'lkn_wcip_quote_actions';

	/* --------------------------------------------------------------------- */
	/* Helpers                                                               */
	/* --------------------------------------------------------------------- */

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
	}

	protected function tearDown(): void {
		remove_all_filters( 'wp_doing_ajax' );
		remove_all_filters( 'wp_die_ajax_handler' );
		parent::tearDown();
	}

	private function admin(): WcPaymentInvoiceAdmin {
		return new WcPaymentInvoiceAdmin( 'wc-invoice-payment', '2.14.1' );
	}

	/**
	 * Executa um handler AJAX e devolve o JSON decodificado.
	 *
	 * `wp_send_json_*` ecoa o JSON e encerra via `wp_die()`, que no wp-phpunit
	 * lança `WPDieException`.
	 *
	 * @param string               $method Método do admin.
	 * @param string               $nonce  Nonce enviado em `security`.
	 * @param array<string, mixed> $post   Campos extras.
	 *
	 * @return array<string, mixed>|null
	 */
	private function call_handler( string $method, string $nonce, array $post = array() ): ?array {
		$admin = $this->admin();

		$_POST = array_merge(
			array(
				'security' => $nonce,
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

	private function create_regular_order( int $customer_id, string $status ): WC_Order {
		return $this->create_order(
			array(),
			array(
				'customer_id' => $customer_id,
				'status'      => $status,
			)
		);
	}

	/* --------------------------------------------------------------------- */
	/* Cliente comum não executa ações de orçamento                           */
	/* --------------------------------------------------------------------- */

	public function test_customer_with_rest_nonce_cannot_approve_completed_order_as_quote(): void {
		$victim   = self::factory()->user->create( array( 'role' => 'customer' ) );
		$attacker = self::factory()->user->create( array( 'role' => 'customer' ) );
		$order    = $this->create_regular_order( $victim, 'completed' );

		update_option( 'lkn_wcip_quote_mode', 'yes' );
		update_option( 'lkn_wcip_create_invoice_automatically', 'yes' );

		wp_set_current_user( $attacker );

		$response = $this->call_handler(
			'ajax_approve_quote_only',
			wp_create_nonce( 'wp_rest' ),
			array( 'quote_id' => $order->get_id() )
		);

		$this->assertIsArray( $response );
		$this->assertFalse( $response['success'], 'Cliente comum não pode aprovar pedido alheio.' );
		$this->assertNotSame( 'quote-approved', wc_get_order( $order->get_id() )->get_status() );
	}

	public function test_customer_with_rest_nonce_cannot_send_order_to_awaiting(): void {
		$victim   = self::factory()->user->create( array( 'role' => 'customer' ) );
		$attacker = self::factory()->user->create( array( 'role' => 'customer' ) );
		$order    = $this->create_regular_order( $victim, 'completed' );

		wp_set_current_user( $attacker );

		$response = $this->call_handler(
			'ajax_approve_quote',
			wp_create_nonce( 'wp_rest' ),
			array( 'quote_id' => $order->get_id() )
		);

		$this->assertIsArray( $response );
		$this->assertFalse( $response['success'], 'Cliente comum não pode alterar status de pedido alheio.' );
		$this->assertNotSame( 'quote-awaiting', wc_get_order( $order->get_id() )->get_status() );
	}

	public function test_customer_with_rest_nonce_cannot_create_invoice(): void {
		$victim   = self::factory()->user->create( array( 'role' => 'customer' ) );
		$attacker = self::factory()->user->create( array( 'role' => 'customer' ) );
		$quote    = $this->create_quote( $victim, 'quote-awaiting' );

		wp_set_current_user( $attacker );

		$response = $this->call_handler(
			'ajax_create_invoice',
			wp_create_nonce( 'wp_rest' ),
			array( 'quote_id' => $quote->get_id() )
		);

		$this->assertIsArray( $response );
		$this->assertFalse( $response['success'], 'Cliente comum não pode gerar fatura de orçamento alheio.' );
		$this->assertEmpty( wc_get_order( $quote->get_id() )->get_meta( '_wc_lkn_invoice_id' ) );
	}

	public function test_customer_with_rest_nonce_cannot_send_quote_email(): void {
		$victim   = self::factory()->user->create( array( 'role' => 'customer' ) );
		$attacker = self::factory()->user->create( array( 'role' => 'customer' ) );
		$quote    = $this->create_quote( $victim, 'quote-awaiting' );

		$this->intercept_mail();
		wp_set_current_user( $attacker );

		$response = $this->call_handler(
			'ajax_send_quote_email',
			wp_create_nonce( 'wp_rest' ),
			array( 'quote_id' => $quote->get_id() )
		);

		$this->assertIsArray( $response );
		$this->assertFalse( $response['success'], 'Cliente comum não pode disparar email de orçamento.' );
		$this->assertEmpty( $this->mails, 'Nenhum email deve ter sido enviado.' );
	}

	/* --------------------------------------------------------------------- */
	/* Nonce dedicado e validação de orçamento/status                          */
	/* --------------------------------------------------------------------- */

	public function test_admin_rest_nonce_is_not_accepted_by_quote_actions(): void {
		$admin = self::factory()->user->create( array( 'role' => 'administrator' ) );
		$quote = $this->create_quote( self::factory()->user->create( array( 'role' => 'customer' ) ), 'quote-request' );

		wp_set_current_user( $admin );

		$response = $this->call_handler(
			'ajax_approve_quote',
			wp_create_nonce( 'wp_rest' ),
			array( 'quote_id' => $quote->get_id() )
		);

		$this->assertIsArray( $response );
		$this->assertFalse( $response['success'] );
	}

	public function test_admin_with_quote_nonce_can_approve_quote(): void {
		$admin = self::factory()->user->create( array( 'role' => 'administrator' ) );
		$quote = $this->create_quote( self::factory()->user->create( array( 'role' => 'customer' ) ), 'quote-request' );

		wp_set_current_user( $admin );

		$response = $this->call_handler(
			'ajax_approve_quote',
			wp_create_nonce( self::QUOTE_NONCE ),
			array( 'quote_id' => $quote->get_id() )
		);

		$this->assertIsArray( $response );
		$this->assertTrue( $response['success'] );
		$this->assertSame( 'quote-awaiting', wc_get_order( $quote->get_id() )->get_status() );
	}

	public function test_admin_cannot_approve_regular_order_as_quote(): void {
		$admin = self::factory()->user->create( array( 'role' => 'administrator' ) );
		$order = $this->create_regular_order( self::factory()->user->create( array( 'role' => 'customer' ) ), 'completed' );

		update_option( 'lkn_wcip_quote_mode', 'yes' );
		update_option( 'lkn_wcip_create_invoice_automatically', 'yes' );

		wp_set_current_user( $admin );

		$response = $this->call_handler(
			'ajax_approve_quote_only',
			wp_create_nonce( self::QUOTE_NONCE ),
			array( 'quote_id' => $order->get_id() )
		);

		$this->assertIsArray( $response );
		$this->assertFalse( $response['success'] );
		$this->assertSame( 'completed', wc_get_order( $order->get_id() )->get_status() );
	}

	public function test_admin_cannot_create_invoice_from_quote_in_disallowed_status(): void {
		$admin = self::factory()->user->create( array( 'role' => 'administrator' ) );
		$quote = $this->create_quote( self::factory()->user->create( array( 'role' => 'customer' ) ), 'quote-awaiting' );

		wp_set_current_user( $admin );

		$response = $this->call_handler(
			'ajax_create_invoice',
			wp_create_nonce( self::QUOTE_NONCE ),
			array( 'quote_id' => $quote->get_id() )
		);

		$this->assertIsArray( $response );
		$this->assertFalse( $response['success'] );
	}

	public function test_admin_with_quote_nonce_can_create_invoice_from_approved_quote(): void {
		$admin = self::factory()->user->create( array( 'role' => 'administrator' ) );
		$quote = $this->create_quote( self::factory()->user->create( array( 'role' => 'customer' ) ), 'quote-approved' );

		wp_set_current_user( $admin );

		$response = $this->call_handler(
			'ajax_create_invoice',
			wp_create_nonce( self::QUOTE_NONCE ),
			array( 'quote_id' => $quote->get_id() )
		);

		$this->assertIsArray( $response );
		$this->assertTrue( $response['success'] );
		$this->assertNotEmpty( wc_get_order( $quote->get_id() )->get_meta( '_wc_lkn_invoice_id' ) );
	}
}
