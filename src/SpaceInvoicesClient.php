<?php

declare(strict_types=1);

namespace SpaceInvoices;

use InvalidArgumentException;
use SpaceInvoices\Http\ClientConfig;
use SpaceInvoices\Http\CurlTransport;
use SpaceInvoices\Http\Transport;
use SpaceInvoices\Http\TransportInterface;

/**
 * Official Space Invoices PHP SDK client (@generated). DO NOT EDIT.
 *
 * @property-read Resources\AccountWebhooksResource $accountWebhooks
 * @property-read Resources\AccountingResource $accounting
 * @property-read Resources\ActivitiesResource $activities
 * @property-read Resources\AdvanceInvoicesResource $advanceInvoices
 * @property-read Resources\BusinessUnitsResource $businessUnits
 * @property-read Resources\CompanyRegistryResource $companyRegistry
 * @property-read Resources\CreditNotesResource $creditNotes
 * @property-read Resources\CurrencyResource $currency
 * @property-read Resources\CustomersResource $customers
 * @property-read Resources\DeliveryNotesResource $deliveryNotes
 * @property-read Resources\DocumentsResource $documents
 * @property-read Resources\EInvoicingResource $eInvoicing
 * @property-read Resources\ESlogResource $eSlog
 * @property-read Resources\EetCertificateResource $eetCertificate
 * @property-read Resources\EetSettingsResource $eetSettings
 * @property-read Resources\EmailResource $email
 * @property-read Resources\EntitiesResource $entities
 * @property-read Resources\EntityApiKeysResource $entityApiKeys
 * @property-read Resources\EntityInvitationsResource $entityInvitations
 * @property-read Resources\EntityStatsResource $entityStats
 * @property-read Resources\EntityUsersResource $entityUsers
 * @property-read Resources\EstimatesResource $estimates
 * @property-read Resources\ExpensesResource $expenses
 * @property-read Resources\ExportsResource $exports
 * @property-read Resources\FilesResource $files
 * @property-read Resources\FinaCertificateResource $finaCertificate
 * @property-read Resources\FinaDevicesResource $finaDevices
 * @property-read Resources\FinaPremisesResource $finaPremises
 * @property-read Resources\FinaSettingsResource $finaSettings
 * @property-read Resources\FinancialCategoriesResource $financialCategories
 * @property-read Resources\FursCertificateResource $fursCertificate
 * @property-read Resources\FursDevicesResource $fursDevices
 * @property-read Resources\FursInternalActResource $fursInternalAct
 * @property-read Resources\FursPremisesResource $fursPremises
 * @property-read Resources\FursSettingsResource $fursSettings
 * @property-read Resources\HealthResource $health
 * @property-read Resources\IndexResource $index
 * @property-read Resources\InvoicesResource $invoices
 * @property-read Resources\ItemsResource $items
 * @property-read Resources\LegacyMigrationResource $legacyMigration
 * @property-read Resources\LocaleResource $locale
 * @property-read Resources\OrderIntegrationsResource $orderIntegrations
 * @property-read Resources\OrdersResource $orders
 * @property-read Resources\PaymentRemindersResource $paymentReminders
 * @property-read Resources\PaymentsResource $payments
 * @property-read Resources\PointOfSaleResource $pointOfSale
 * @property-read Resources\PriceListsResource $priceLists
 * @property-read Resources\PtAtcudSeriesResource $ptAtcudSeries
 * @property-read Resources\PtSafTResource $ptSafT
 * @property-read Resources\PurchaseOrdersResource $purchaseOrders
 * @property-read Resources\RecurringInvoicesResource $recurringInvoices
 * @property-read Resources\RevenueRecognitionResource $revenueRecognition
 * @property-read Resources\ShipmentsResource $shipments
 * @property-read Resources\ShippingConnectionsResource $shippingConnections
 * @property-read Resources\StripeAppResource $stripeApp
 * @property-read Resources\SubscriptionsResource $subscriptions
 * @property-read Resources\TaxRateEstimatesResource $taxRateEstimates
 * @property-read Resources\TaxReportsResource $taxReports
 * @property-read Resources\TaxesResource $taxes
 * @property-read Resources\TicketBaiResource $ticketBai
 * @property-read Resources\TransactionTypeResource $transactionType
 * @property-read Resources\TravelOrdersResource $travelOrders
 * @property-read Resources\UjpResource $ujp
 * @property-read Resources\UploadResource $upload
 * @property-read Resources\UsersResource $users
 * @property-read Resources\VeriFactuResource $veriFactu
 * @property-read Resources\ViesResource $vies
 * @property-read Resources\WarehousesResource $warehouses
 * @property-read Resources\WebhooksResource $webhooks
 * @property-read Resources\WhiteLabelSubscriptionsResource $whiteLabelSubscriptions
 * @property-read Resources\WhiteLabelsResource $whiteLabels
 */
final class SpaceInvoicesClient
{
    /** @var array<string, class-string> */
    private const RESOURCE_MAP = [
        'accountWebhooks' => Resources\AccountWebhooksResource::class,
        'accounting' => Resources\AccountingResource::class,
        'activities' => Resources\ActivitiesResource::class,
        'advanceInvoices' => Resources\AdvanceInvoicesResource::class,
        'businessUnits' => Resources\BusinessUnitsResource::class,
        'companyRegistry' => Resources\CompanyRegistryResource::class,
        'creditNotes' => Resources\CreditNotesResource::class,
        'currency' => Resources\CurrencyResource::class,
        'customers' => Resources\CustomersResource::class,
        'deliveryNotes' => Resources\DeliveryNotesResource::class,
        'documents' => Resources\DocumentsResource::class,
        'eInvoicing' => Resources\EInvoicingResource::class,
        'eSlog' => Resources\ESlogResource::class,
        'eetCertificate' => Resources\EetCertificateResource::class,
        'eetSettings' => Resources\EetSettingsResource::class,
        'email' => Resources\EmailResource::class,
        'entities' => Resources\EntitiesResource::class,
        'entityApiKeys' => Resources\EntityApiKeysResource::class,
        'entityInvitations' => Resources\EntityInvitationsResource::class,
        'entityStats' => Resources\EntityStatsResource::class,
        'entityUsers' => Resources\EntityUsersResource::class,
        'estimates' => Resources\EstimatesResource::class,
        'expenses' => Resources\ExpensesResource::class,
        'exports' => Resources\ExportsResource::class,
        'files' => Resources\FilesResource::class,
        'finaCertificate' => Resources\FinaCertificateResource::class,
        'finaDevices' => Resources\FinaDevicesResource::class,
        'finaPremises' => Resources\FinaPremisesResource::class,
        'finaSettings' => Resources\FinaSettingsResource::class,
        'financialCategories' => Resources\FinancialCategoriesResource::class,
        'fursCertificate' => Resources\FursCertificateResource::class,
        'fursDevices' => Resources\FursDevicesResource::class,
        'fursInternalAct' => Resources\FursInternalActResource::class,
        'fursPremises' => Resources\FursPremisesResource::class,
        'fursSettings' => Resources\FursSettingsResource::class,
        'health' => Resources\HealthResource::class,
        'index' => Resources\IndexResource::class,
        'invoices' => Resources\InvoicesResource::class,
        'items' => Resources\ItemsResource::class,
        'legacyMigration' => Resources\LegacyMigrationResource::class,
        'locale' => Resources\LocaleResource::class,
        'orderIntegrations' => Resources\OrderIntegrationsResource::class,
        'orders' => Resources\OrdersResource::class,
        'paymentReminders' => Resources\PaymentRemindersResource::class,
        'payments' => Resources\PaymentsResource::class,
        'pointOfSale' => Resources\PointOfSaleResource::class,
        'priceLists' => Resources\PriceListsResource::class,
        'ptAtcudSeries' => Resources\PtAtcudSeriesResource::class,
        'ptSafT' => Resources\PtSafTResource::class,
        'purchaseOrders' => Resources\PurchaseOrdersResource::class,
        'recurringInvoices' => Resources\RecurringInvoicesResource::class,
        'revenueRecognition' => Resources\RevenueRecognitionResource::class,
        'shipments' => Resources\ShipmentsResource::class,
        'shippingConnections' => Resources\ShippingConnectionsResource::class,
        'stripeApp' => Resources\StripeAppResource::class,
        'subscriptions' => Resources\SubscriptionsResource::class,
        'taxRateEstimates' => Resources\TaxRateEstimatesResource::class,
        'taxReports' => Resources\TaxReportsResource::class,
        'taxes' => Resources\TaxesResource::class,
        'ticketBai' => Resources\TicketBaiResource::class,
        'transactionType' => Resources\TransactionTypeResource::class,
        'travelOrders' => Resources\TravelOrdersResource::class,
        'ujp' => Resources\UjpResource::class,
        'upload' => Resources\UploadResource::class,
        'users' => Resources\UsersResource::class,
        'veriFactu' => Resources\VeriFactuResource::class,
        'vies' => Resources\ViesResource::class,
        'warehouses' => Resources\WarehousesResource::class,
        'webhooks' => Resources\WebhooksResource::class,
        'whiteLabelSubscriptions' => Resources\WhiteLabelSubscriptionsResource::class,
        'whiteLabels' => Resources\WhiteLabelsResource::class,
    ];

    private readonly Transport $transport;

    /** @var array<string, object> */
    private array $resources = [];

    /**
     * @param string|(callable(): string)|null $accessToken
     * @param (callable(int, array<string, string>, string): void)|null $onUnauthorized
     */
    public function __construct(
        string|callable|null $accessToken = null,
        ?string $baseUrl = null,
        ?string $entityId = null,
        ?string $accountId = null,
        ?string $clientName = null,
        float $timeout = ClientConfig::DEFAULT_TIMEOUT_SECONDS,
        int $maxRetries = ClientConfig::DEFAULT_MAX_RETRIES,
        ?callable $onUnauthorized = null,
        ?TransportInterface $httpTransport = null,
    ) {
        $config = new ClientConfig(
            accessToken: $accessToken,
            baseUrl: $baseUrl,
            entityId: $entityId,
            accountId: $accountId,
            clientName: $clientName,
            timeout: $timeout,
            maxRetries: $maxRetries,
            onUnauthorized: $onUnauthorized,
        );
        $this->transport = new Transport($config, $httpTransport ?? new CurlTransport());
    }

    public function __get(string $name): object
    {
        $class = self::RESOURCE_MAP[$name] ?? null;
        if ($class === null) {
            throw new InvalidArgumentException("Unknown Space Invoices resource: {$name}");
        }
        return $this->resourceByClass($name, $class);
    }

    public function __isset(string $name): bool
    {
        return isset(self::RESOURCE_MAP[$name]);
    }

    /**
     * @template T of object
     * @param class-string<T> $class
     * @return T
     */
    private function resourceByClass(string $name, string $class): object
    {
        if (isset($this->resources[$name]) && $this->resources[$name] instanceof $class) {
            return $this->resources[$name];
        }
        $instance = new $class($this->transport);
        $this->resources[$name] = $instance;
        return $instance;
    }

    public function accountWebhooks(): Resources\AccountWebhooksResource
    {
        return $this->resourceByClass('accountWebhooks', Resources\AccountWebhooksResource::class);
    }

    public function accounting(): Resources\AccountingResource
    {
        return $this->resourceByClass('accounting', Resources\AccountingResource::class);
    }

    public function activities(): Resources\ActivitiesResource
    {
        return $this->resourceByClass('activities', Resources\ActivitiesResource::class);
    }

    public function advanceInvoices(): Resources\AdvanceInvoicesResource
    {
        return $this->resourceByClass('advanceInvoices', Resources\AdvanceInvoicesResource::class);
    }

    public function businessUnits(): Resources\BusinessUnitsResource
    {
        return $this->resourceByClass('businessUnits', Resources\BusinessUnitsResource::class);
    }

    public function companyRegistry(): Resources\CompanyRegistryResource
    {
        return $this->resourceByClass('companyRegistry', Resources\CompanyRegistryResource::class);
    }

    public function creditNotes(): Resources\CreditNotesResource
    {
        return $this->resourceByClass('creditNotes', Resources\CreditNotesResource::class);
    }

    public function currency(): Resources\CurrencyResource
    {
        return $this->resourceByClass('currency', Resources\CurrencyResource::class);
    }

    public function customers(): Resources\CustomersResource
    {
        return $this->resourceByClass('customers', Resources\CustomersResource::class);
    }

    public function deliveryNotes(): Resources\DeliveryNotesResource
    {
        return $this->resourceByClass('deliveryNotes', Resources\DeliveryNotesResource::class);
    }

    public function documents(): Resources\DocumentsResource
    {
        return $this->resourceByClass('documents', Resources\DocumentsResource::class);
    }

    public function eInvoicing(): Resources\EInvoicingResource
    {
        return $this->resourceByClass('eInvoicing', Resources\EInvoicingResource::class);
    }

    public function eSlog(): Resources\ESlogResource
    {
        return $this->resourceByClass('eSlog', Resources\ESlogResource::class);
    }

    public function eetCertificate(): Resources\EetCertificateResource
    {
        return $this->resourceByClass('eetCertificate', Resources\EetCertificateResource::class);
    }

    public function eetSettings(): Resources\EetSettingsResource
    {
        return $this->resourceByClass('eetSettings', Resources\EetSettingsResource::class);
    }

    public function email(): Resources\EmailResource
    {
        return $this->resourceByClass('email', Resources\EmailResource::class);
    }

    public function entities(): Resources\EntitiesResource
    {
        return $this->resourceByClass('entities', Resources\EntitiesResource::class);
    }

    public function entityApiKeys(): Resources\EntityApiKeysResource
    {
        return $this->resourceByClass('entityApiKeys', Resources\EntityApiKeysResource::class);
    }

    public function entityInvitations(): Resources\EntityInvitationsResource
    {
        return $this->resourceByClass('entityInvitations', Resources\EntityInvitationsResource::class);
    }

    public function entityStats(): Resources\EntityStatsResource
    {
        return $this->resourceByClass('entityStats', Resources\EntityStatsResource::class);
    }

    public function entityUsers(): Resources\EntityUsersResource
    {
        return $this->resourceByClass('entityUsers', Resources\EntityUsersResource::class);
    }

    public function estimates(): Resources\EstimatesResource
    {
        return $this->resourceByClass('estimates', Resources\EstimatesResource::class);
    }

    public function expenses(): Resources\ExpensesResource
    {
        return $this->resourceByClass('expenses', Resources\ExpensesResource::class);
    }

    public function exports(): Resources\ExportsResource
    {
        return $this->resourceByClass('exports', Resources\ExportsResource::class);
    }

    public function files(): Resources\FilesResource
    {
        return $this->resourceByClass('files', Resources\FilesResource::class);
    }

    public function finaCertificate(): Resources\FinaCertificateResource
    {
        return $this->resourceByClass('finaCertificate', Resources\FinaCertificateResource::class);
    }

    public function finaDevices(): Resources\FinaDevicesResource
    {
        return $this->resourceByClass('finaDevices', Resources\FinaDevicesResource::class);
    }

    public function finaPremises(): Resources\FinaPremisesResource
    {
        return $this->resourceByClass('finaPremises', Resources\FinaPremisesResource::class);
    }

    public function finaSettings(): Resources\FinaSettingsResource
    {
        return $this->resourceByClass('finaSettings', Resources\FinaSettingsResource::class);
    }

    public function financialCategories(): Resources\FinancialCategoriesResource
    {
        return $this->resourceByClass('financialCategories', Resources\FinancialCategoriesResource::class);
    }

    public function fursCertificate(): Resources\FursCertificateResource
    {
        return $this->resourceByClass('fursCertificate', Resources\FursCertificateResource::class);
    }

    public function fursDevices(): Resources\FursDevicesResource
    {
        return $this->resourceByClass('fursDevices', Resources\FursDevicesResource::class);
    }

    public function fursInternalAct(): Resources\FursInternalActResource
    {
        return $this->resourceByClass('fursInternalAct', Resources\FursInternalActResource::class);
    }

    public function fursPremises(): Resources\FursPremisesResource
    {
        return $this->resourceByClass('fursPremises', Resources\FursPremisesResource::class);
    }

    public function fursSettings(): Resources\FursSettingsResource
    {
        return $this->resourceByClass('fursSettings', Resources\FursSettingsResource::class);
    }

    public function health(): Resources\HealthResource
    {
        return $this->resourceByClass('health', Resources\HealthResource::class);
    }

    public function index(): Resources\IndexResource
    {
        return $this->resourceByClass('index', Resources\IndexResource::class);
    }

    public function invoices(): Resources\InvoicesResource
    {
        return $this->resourceByClass('invoices', Resources\InvoicesResource::class);
    }

    public function items(): Resources\ItemsResource
    {
        return $this->resourceByClass('items', Resources\ItemsResource::class);
    }

    public function legacyMigration(): Resources\LegacyMigrationResource
    {
        return $this->resourceByClass('legacyMigration', Resources\LegacyMigrationResource::class);
    }

    public function locale(): Resources\LocaleResource
    {
        return $this->resourceByClass('locale', Resources\LocaleResource::class);
    }

    public function orderIntegrations(): Resources\OrderIntegrationsResource
    {
        return $this->resourceByClass('orderIntegrations', Resources\OrderIntegrationsResource::class);
    }

    public function orders(): Resources\OrdersResource
    {
        return $this->resourceByClass('orders', Resources\OrdersResource::class);
    }

    public function paymentReminders(): Resources\PaymentRemindersResource
    {
        return $this->resourceByClass('paymentReminders', Resources\PaymentRemindersResource::class);
    }

    public function payments(): Resources\PaymentsResource
    {
        return $this->resourceByClass('payments', Resources\PaymentsResource::class);
    }

    public function pointOfSale(): Resources\PointOfSaleResource
    {
        return $this->resourceByClass('pointOfSale', Resources\PointOfSaleResource::class);
    }

    public function priceLists(): Resources\PriceListsResource
    {
        return $this->resourceByClass('priceLists', Resources\PriceListsResource::class);
    }

    public function ptAtcudSeries(): Resources\PtAtcudSeriesResource
    {
        return $this->resourceByClass('ptAtcudSeries', Resources\PtAtcudSeriesResource::class);
    }

    public function ptSafT(): Resources\PtSafTResource
    {
        return $this->resourceByClass('ptSafT', Resources\PtSafTResource::class);
    }

    public function purchaseOrders(): Resources\PurchaseOrdersResource
    {
        return $this->resourceByClass('purchaseOrders', Resources\PurchaseOrdersResource::class);
    }

    public function recurringInvoices(): Resources\RecurringInvoicesResource
    {
        return $this->resourceByClass('recurringInvoices', Resources\RecurringInvoicesResource::class);
    }

    public function revenueRecognition(): Resources\RevenueRecognitionResource
    {
        return $this->resourceByClass('revenueRecognition', Resources\RevenueRecognitionResource::class);
    }

    public function shipments(): Resources\ShipmentsResource
    {
        return $this->resourceByClass('shipments', Resources\ShipmentsResource::class);
    }

    public function shippingConnections(): Resources\ShippingConnectionsResource
    {
        return $this->resourceByClass('shippingConnections', Resources\ShippingConnectionsResource::class);
    }

    public function stripeApp(): Resources\StripeAppResource
    {
        return $this->resourceByClass('stripeApp', Resources\StripeAppResource::class);
    }

    public function subscriptions(): Resources\SubscriptionsResource
    {
        return $this->resourceByClass('subscriptions', Resources\SubscriptionsResource::class);
    }

    public function taxRateEstimates(): Resources\TaxRateEstimatesResource
    {
        return $this->resourceByClass('taxRateEstimates', Resources\TaxRateEstimatesResource::class);
    }

    public function taxReports(): Resources\TaxReportsResource
    {
        return $this->resourceByClass('taxReports', Resources\TaxReportsResource::class);
    }

    public function taxes(): Resources\TaxesResource
    {
        return $this->resourceByClass('taxes', Resources\TaxesResource::class);
    }

    public function ticketBai(): Resources\TicketBaiResource
    {
        return $this->resourceByClass('ticketBai', Resources\TicketBaiResource::class);
    }

    public function transactionType(): Resources\TransactionTypeResource
    {
        return $this->resourceByClass('transactionType', Resources\TransactionTypeResource::class);
    }

    public function travelOrders(): Resources\TravelOrdersResource
    {
        return $this->resourceByClass('travelOrders', Resources\TravelOrdersResource::class);
    }

    public function ujp(): Resources\UjpResource
    {
        return $this->resourceByClass('ujp', Resources\UjpResource::class);
    }

    public function upload(): Resources\UploadResource
    {
        return $this->resourceByClass('upload', Resources\UploadResource::class);
    }

    public function users(): Resources\UsersResource
    {
        return $this->resourceByClass('users', Resources\UsersResource::class);
    }

    public function veriFactu(): Resources\VeriFactuResource
    {
        return $this->resourceByClass('veriFactu', Resources\VeriFactuResource::class);
    }

    public function vies(): Resources\ViesResource
    {
        return $this->resourceByClass('vies', Resources\ViesResource::class);
    }

    public function warehouses(): Resources\WarehousesResource
    {
        return $this->resourceByClass('warehouses', Resources\WarehousesResource::class);
    }

    public function webhooks(): Resources\WebhooksResource
    {
        return $this->resourceByClass('webhooks', Resources\WebhooksResource::class);
    }

    public function whiteLabelSubscriptions(): Resources\WhiteLabelSubscriptionsResource
    {
        return $this->resourceByClass('whiteLabelSubscriptions', Resources\WhiteLabelSubscriptionsResource::class);
    }

    public function whiteLabels(): Resources\WhiteLabelsResource
    {
        return $this->resourceByClass('whiteLabels', Resources\WhiteLabelsResource::class);
    }

}
