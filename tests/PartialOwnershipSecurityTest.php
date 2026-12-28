<?php
/**
 * Propriedade do pedido nos endpoints REST de pagamento parcial.
 *
 * Cobre o relato do miielp (continuação do CVE-2025-14971): os handlers
 * guests confiavam na idade do pedido (24h) e no `userId` enviado pelo
 * cliente, então qualquer anônimo podia criar/cancelar pagamentos parciais
 * de pedidos alheios e o GET `resume_partial` era público.
 *
 * @package LknWc\WcInvoicePayment\Tests
 */

namespace LknWc\WcInvoicePayment\Tests;

use LknWc\WcInvoicePayment\Includes\WcPaymentInvoiceEndpoint;
use WP_Error;
use WP_REST_Request;
use WC_Order;

final class PartialOwnershipSecurityTest extends TestCase {

	private function endpoint(): WcPaymentInvoiceEndpoint {
		return new WcPaymentInvoiceEndpoint();
	}

	private function partial_order( int $customer_id, array $meta = array() ): WC_Order {
		return $this->create_order(
			array(),
			array(
				'customer_id' => $customer_id,
				'status'      => 'wc-partial-pend',
				'meta'        => array_merge(
					array(
						'_wc_lkn_is_partial_order'        => 'yes',
						'_wc_lkn_parent_id'               => 0,
						'_wc_lkn_pay_remaining_pending'   => 'yes',
					),
					$meta
				),
			)
		);
	}

	private function request( string $method, string $route, array $params = array(), ?string $nonce = null ): WP_REST_Request {
		$request = new WP_REST_Request( $method, $route );

		foreach ( $params as $key => $value ) {
			$request->set_param( $key, $value );
		}

		if ( null !== $nonce ) {
			$request->set_header( 'X-WP-Nonce', $nonce );
		}

		return $request;
	}

	private function guest_nonce(): string {
		return wp_create_nonce( 'wp_rest' );
	}

	/**
	 * Resolve o permission_callback registrado para uma rota REST.
	 *
	 * @param string $route Rota completa com regex.
	 *
	 * @return callable|null
	 */
	private function route_permission_callback( string $route ) {
		do_action( 'rest_api_init' );

		$routes   = rest_get_server()->get_routes();
		$handlers = $routes[ $route ] ?? array();

		foreach ( $handlers as $handler ) {
			if ( ! empty( $handler['permission_callback'] ) ) {
				return $handler['permission_callback'];
			}
		}

		return null;
	}

	/* --------------------------------------------------------------------- */
	/* criar pagamento parcial                                                */
	/* --------------------------------------------------------------------- */

	public function test_guest_cannot_create_partial_payment_without_order_key(): void {
		$order = $this->create_order( array(), array( 'customer_id' => 0 ) );

		$response = $this->endpoint()->checkCreatePartialPaymentPermission(
			$this->request(
				'POST',
				'/invoice_payments/create_partial_payment',
				array(
					'orderId'    => $order->get_id(),
					'partialAmount' => 10,
					'userId'     => 0,
				),
				$this->guest_nonce()
			)
		);

		$this->assertInstanceOf( WP_Error::class, $response, 'Guest sem order key não pode criar pagamento parcial.' );
		$this->assertSame( 403, $response->get_error_data()['status'] );
	}

	public function test_guest_cannot_use_guessed_user_id_as_authorization(): void {
		$victim = self::factory()->user->create( array( 'role' => 'customer' ) );
		$order  = $this->create_order( array(), array( 'customer_id' => $victim ) );

		$response = $this->endpoint()->checkCreatePartialPaymentPermission(
			$this->request(
				'POST',
				'/invoice_payments/create_partial_payment',
				array(
					'orderId'       => $order->get_id(),
					'partialAmount' => 10,
					'userId'        => $victim,
				),
				$this->guest_nonce()
			)
		);

		$this->assertInstanceOf( WP_Error::class, $response, 'userId enviado pelo cliente não autoriza acesso.' );
		$this->assertSame( 403, $response->get_error_data()['status'] );
	}

	public function test_guest_with_valid_order_key_can_create_partial_payment(): void {
		$order = $this->create_order( array(), array( 'customer_id' => 0 ) );

		$response = $this->endpoint()->checkCreatePartialPaymentPermission(
			$this->request(
				'POST',
				'/invoice_payments/create_partial_payment',
				array(
					'orderId'       => $order->get_id(),
					'partialAmount' => 10,
					'orderKey'      => $order->get_order_key(),
				),
				$this->guest_nonce()
			)
		);

		$this->assertTrue( $response, 'Dono guest com order key válida deve conseguir criar pagamento parcial.' );
	}

	public function test_guest_with_wrong_order_key_is_rejected(): void {
		$order = $this->create_order( array(), array( 'customer_id' => 0 ) );

		$response = $this->endpoint()->checkCreatePartialPaymentPermission(
			$this->request(
				'POST',
				'/invoice_payments/create_partial_payment',
				array(
					'orderId'       => $order->get_id(),
					'partialAmount' => 10,
					'orderKey'      => 'chave-invalida',
				),
				$this->guest_nonce()
			)
		);

		$this->assertInstanceOf( WP_Error::class, $response );
		$this->assertSame( 403, $response->get_error_data()['status'] );
	}

	public function test_logged_customer_cannot_create_partial_payment_on_other_customer_order(): void {
		$victim   = self::factory()->user->create( array( 'role' => 'customer' ) );
		$attacker = self::factory()->user->create( array( 'role' => 'customer' ) );
		$order    = $this->create_order( array(), array( 'customer_id' => $victim ) );

		wp_set_current_user( $attacker );

		$response = $this->endpoint()->checkCreatePartialPaymentPermission(
			$this->request(
				'POST',
				'/invoice_payments/create_partial_payment',
				array(
					'orderId'       => $order->get_id(),
					'partialAmount' => 10,
				),
				wp_create_nonce( 'wp_rest' )
			)
		);

		$this->assertInstanceOf( WP_Error::class, $response );
		$this->assertSame( 403, $response->get_error_data()['status'] );
		wp_set_current_user( 0 );
	}

	public function test_order_owner_can_create_partial_payment(): void {
		$customer = self::factory()->user->create( array( 'role' => 'customer' ) );
		$order    = $this->create_order( array(), array( 'customer_id' => $customer ) );

		wp_set_current_user( $customer );

		$response = $this->endpoint()->checkCreatePartialPaymentPermission(
			$this->request(
				'POST',
				'/invoice_payments/create_partial_payment',
				array(
					'orderId'       => $order->get_id(),
					'partialAmount' => 10,
				),
				wp_create_nonce( 'wp_rest' )
			)
		);

		$this->assertTrue( $response );
		wp_set_current_user( 0 );
	}

	/* --------------------------------------------------------------------- */
	/* cancelar pagamento parcial                                             */
	/* --------------------------------------------------------------------- */

	public function test_guest_cannot_cancel_other_customers_recent_partial_order(): void {
		$victim = self::factory()->user->create( array( 'role' => 'customer' ) );
		$partial = $this->partial_order( $victim );

		$response = $this->endpoint()->checkCancelPartialPaymentPermission(
			$this->request(
				'POST',
				'/invoice_payments/cancel_partial_payment',
				array( 'partialOrderId' => $partial->get_id() ),
				$this->guest_nonce()
			)
		);

		$this->assertInstanceOf( WP_Error::class, $response, 'Recência não substitui prova de posse.' );
		$this->assertSame( 403, $response->get_error_data()['status'] );
	}

	public function test_guest_with_order_key_can_cancel_partial_order(): void {
		$partial = $this->partial_order( 0 );

		$response = $this->endpoint()->checkCancelPartialPaymentPermission(
			$this->request(
				'POST',
				'/invoice_payments/cancel_partial_payment',
				array(
					'partialOrderId' => $partial->get_id(),
					'orderKey'       => $partial->get_order_key(),
				),
				$this->guest_nonce()
			)
		);

		$this->assertTrue( $response );
	}

	public function test_guest_without_order_key_cannot_cancel_pending_parent_order(): void {
		$order = $this->create_order(
			array(),
			array(
				'customer_id' => 0,
				'meta'        => array( '_wc_lkn_pay_remaining_pending' => 'yes' ),
			)
		);

		$response = $this->endpoint()->checkCancelPartialPaymentPermission(
			$this->request(
				'POST',
				'/invoice_payments/cancel_partial_payment',
				array( 'orderId' => $order->get_id() ),
				$this->guest_nonce()
			)
		);

		$this->assertInstanceOf( WP_Error::class, $response );
		$this->assertSame( 403, $response->get_error_data()['status'] );
	}

	/* --------------------------------------------------------------------- */
	/* substituir filho pendente                                              */
	/* --------------------------------------------------------------------- */

	public function test_guest_cannot_replace_pending_partial_without_order_key(): void {
		$partial = $this->partial_order( 0 );
		$parent  = $this->create_order(
			array(),
			array(
				'customer_id' => 0,
				'meta'        => array(
					'_wc_lkn_partials_id'           => array( $partial->get_id() ),
					'_wc_lkn_pay_remaining_pending' => 'yes',
				),
			)
		);
		$partial->update_meta_data( '_wc_lkn_parent_id', $parent->get_id() );
		$partial->save();

		$response = $this->endpoint()->checkReplacePendingPartialPermission(
			$this->request(
				'POST',
				'/invoice_payments/replace_pending_partial',
				array(
					'orderId'        => $parent->get_id(),
					'pendingChildId' => $partial->get_id(),
				),
				$this->guest_nonce()
			)
		);

		$this->assertInstanceOf( WP_Error::class, $response );
		$this->assertSame( 403, $response->get_error_data()['status'] );
	}

	public function test_guest_with_parent_order_key_can_replace_pending_partial(): void {
		$partial = $this->partial_order( 0 );
		$parent  = $this->create_order(
			array(),
			array(
				'customer_id' => 0,
				'meta'        => array(
					'_wc_lkn_partials_id'           => array( $partial->get_id() ),
					'_wc_lkn_pay_remaining_pending' => 'yes',
				),
			)
		);
		$partial->update_meta_data( '_wc_lkn_parent_id', $parent->get_id() );
		$partial->save();

		$response = $this->endpoint()->checkReplacePendingPartialPermission(
			$this->request(
				'POST',
				'/invoice_payments/replace_pending_partial',
				array(
					'orderId'        => $parent->get_id(),
					'pendingChildId' => $partial->get_id(),
					'orderKey'       => $parent->get_order_key(),
				),
				$this->guest_nonce()
			)
		);

		$this->assertTrue( $response );
	}

	/* --------------------------------------------------------------------- */
	/* resume_partial (GET público)                                           */
	/* --------------------------------------------------------------------- */

	public function test_resume_partial_route_is_not_public(): void {
		$order = $this->create_order(
			array(),
			array(
				'customer_id' => 0,
				'meta'        => array(
					'_wc_lkn_original_total'        => 100,
					'_wc_lkn_total_confirmed'       => 0,
					'_wc_lkn_pay_remaining_pending' => 'yes',
				),
			)
		);

		$route    = '/invoice_payments/resume_partial/(?P<id>\d+)';
		$callback = $this->route_permission_callback( $route );

		$this->assertIsCallable( $callback, 'resume_partial deve ter permission_callback real.' );
		$this->assertNotSame( '__return_true', $callback, 'resume_partial não pode continuar público.' );

		$response = call_user_func(
			$callback,
			$this->request( 'GET', '/invoice_payments/resume_partial/' . $order->get_id(), array( 'id' => $order->get_id() ) )
		);

		$this->assertInstanceOf( WP_Error::class, $response, 'Sem order key o resume_partial deve negar.' );
	}

	public function test_resume_partial_accepts_matching_order_key(): void {
		$order = $this->create_order(
			array(),
			array(
				'customer_id' => 0,
				'meta'        => array(
					'_wc_lkn_original_total'        => 100,
					'_wc_lkn_total_confirmed'       => 0,
					'_wc_lkn_pay_remaining_pending' => 'yes',
				),
			)
		);

		$route    = '/invoice_payments/resume_partial/(?P<id>\d+)';
		$callback = $this->route_permission_callback( $route );
		$this->assertIsCallable( $callback );

		$response = call_user_func(
			$callback,
			$this->request(
				'GET',
				'/invoice_payments/resume_partial/' . $order->get_id(),
				array(
					'id'  => $order->get_id(),
					'key' => $order->get_order_key(),
				)
			)
		);

		$this->assertTrue( $response );
	}

	public function test_resume_partial_accepts_logged_owner(): void {
		$customer = self::factory()->user->create( array( 'role' => 'customer' ) );
		$order    = $this->create_order(
			array(),
			array(
				'customer_id' => $customer,
				'meta'        => array(
					'_wc_lkn_original_total'        => 100,
					'_wc_lkn_total_confirmed'       => 0,
					'_wc_lkn_pay_remaining_pending' => 'yes',
				),
			)
		);

		wp_set_current_user( $customer );

		$route    = '/invoice_payments/resume_partial/(?P<id>\d+)';
		$callback = $this->route_permission_callback( $route );
		$this->assertIsCallable( $callback );

		$response = call_user_func(
			$callback,
			$this->request(
				'GET',
				'/invoice_payments/resume_partial/' . $order->get_id(),
				array( 'id' => $order->get_id() )
			)
		);

		$this->assertTrue( $response );
		wp_set_current_user( 0 );
	}
}
