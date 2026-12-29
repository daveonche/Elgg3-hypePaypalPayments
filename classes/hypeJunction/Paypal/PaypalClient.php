<?php

namespace hypeJunction\Paypal;

use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use PaypalServerSdkLib\Authentication\ClientCredentialsAuthCredentialsBuilder;
use PaypalServerSdkLib\Environment;
use PaypalServerSdkLib\Logging\LoggingConfigurationBuilder;
use PaypalServerSdkLib\PaypalServerSdkClient;
use PaypalServerSdkLib\PaypalServerSdkClientBuilder;

/**
 * PayPal client wrapper for paypal/paypal-server-sdk
 */
class PaypalClient {

	/**
	 * @var string
	 */
	public $environment;

	/**
	 * @var string
	 */
	public $account;

	/**
	 * @var string
	 */
	public $client_id;

	/**
	 * @var string
	 */
	public $secret;

	/**
	 * @var string
	 */
	public $webhook_id;

	/**
	 * @var PaypalServerSdkClient
	 */
	public $client;

	/**
	 * Configure the client
	 */
	public function setup() {

		$this->environment = elgg_get_plugin_setting('environment', 'hypepayments');

		switch ($this->environment) {
			default :
				$this->account = elgg_get_plugin_setting('sandbox_account', 'hypepaypalpayments');
				$this->client_id = elgg_get_plugin_setting('sandbox_client_id', 'hypepaypalpayments');
				$this->secret = elgg_get_plugin_setting('sandbox_secret', 'hypepaypalpayments');
				$this->webhook_id = elgg_get_plugin_setting('sandbox_webhook_id', 'hypepaypalpayments');
				break;

			case 'production' :
				$this->account = elgg_get_plugin_setting('production_account', 'hypepaypalpayments');
				$this->client_id = elgg_get_plugin_setting('production_client_id', 'hypepaypalpayments');
				$this->secret = elgg_get_plugin_setting('production_secret', 'hypepaypalpayments');
				$this->webhook_id = elgg_get_plugin_setting('production_webhook_id', 'hypepaypalpayments');
				break;
		}

		$log_dir = elgg_get_config('dataroot') . 'paypal';
		if (!is_dir($log_dir)) {
			mkdir($log_dir, 0755, true);
		}

		$logger = new Logger('paypal');
		$logger->pushHandler(new StreamHandler($log_dir . "/{$this->environment}.log", Logger::DEBUG));

		$env = $this->environment === 'production' ? Environment::PRODUCTION : Environment::SANDBOX;

		$this->client = PaypalServerSdkClientBuilder::init()
			->environment($env)
			->clientCredentialsAuthCredentials(ClientCredentialsAuthCredentialsBuilder::init($this->client_id, $this->secret))
			->loggingConfiguration(LoggingConfigurationBuilder::init()->logger($logger)->level('DEBUG'))
			->build();
	}
}
