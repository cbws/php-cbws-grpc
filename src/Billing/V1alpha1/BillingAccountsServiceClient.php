<?php
// GENERATED CODE -- DO NOT EDIT!
// source: cbws/billing/v1alpha1/billing_accounts.proto

namespace Cbws\Grpc\Billing\V1alpha1;

use Cbws\Grpc\Transport\ExtGrpcTransport;
use Cbws\Grpc\Transport\Transport;
use Cbws\Grpc\Transport\UnaryCall;

/**
 * Manages billing accounts: the commercial unit usage is rated against. See
 * [BillingAccount][cbws.billing.v1alpha1.BillingAccount].
 */
class BillingAccountsServiceClient
{
    private Transport $transport;

    /**
     * @param Transport|string     $transport a transport, or a hostname to dial over native gRPC
     * @param array<string, mixed> $opts      options for ExtGrpcTransport when $transport is a hostname
     */
    public function __construct(Transport|string $transport, array $opts = [])
    {
        $this->transport = $transport instanceof Transport
            ? $transport
            : new ExtGrpcTransport($transport, $opts);
    }

    public function getTransport(): Transport
    {
        return $this->transport;
    }

    public function close(): void
    {
        $this->transport->close();
    }

    /**
     * Lists the billing accounts of an organization.
     *
     * @return UnaryCall<\Cbws\Grpc\Billing\V1alpha1\ListBillingAccountsResponse>
     */
    public function ListBillingAccounts(\Cbws\Grpc\Billing\V1alpha1\ListBillingAccountsRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.billing.v1alpha1.BillingAccountsService/ListBillingAccounts', $argument, \Cbws\Grpc\Billing\V1alpha1\ListBillingAccountsResponse::class, $metadata, $options);
    }

    /**
     * Gets a billing account.
     *
     * @return UnaryCall<\Cbws\Grpc\Billing\V1alpha1\BillingAccount>
     */
    public function GetBillingAccount(\Cbws\Grpc\Billing\V1alpha1\GetBillingAccountRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.billing.v1alpha1.BillingAccountsService/GetBillingAccount', $argument, \Cbws\Grpc\Billing\V1alpha1\BillingAccount::class, $metadata, $options);
    }

    /**
     * Creates a billing account.
     *
     * @return UnaryCall<\Cbws\Grpc\Longrunning\Operation>
     */
    public function CreateBillingAccount(\Cbws\Grpc\Billing\V1alpha1\CreateBillingAccountRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.billing.v1alpha1.BillingAccountsService/CreateBillingAccount', $argument, \Cbws\Grpc\Longrunning\Operation::class, $metadata, $options);
    }

    /**
     * Changes the display name of a billing account. The display name is the only field that can
     * be changed.
     *
     * @return UnaryCall<\Cbws\Grpc\Longrunning\Operation>
     */
    public function UpdateBillingAccount(\Cbws\Grpc\Billing\V1alpha1\UpdateBillingAccountRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.billing.v1alpha1.BillingAccountsService/UpdateBillingAccount', $argument, \Cbws\Grpc\Longrunning\Operation::class, $metadata, $options);
    }

    /**
     * Deletes a billing account.
     *
     * @return UnaryCall<\Cbws\Grpc\Longrunning\Operation>
     */
    public function DeleteBillingAccount(\Cbws\Grpc\Billing\V1alpha1\DeleteBillingAccountRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.billing.v1alpha1.BillingAccountsService/DeleteBillingAccount', $argument, \Cbws\Grpc\Longrunning\Operation::class, $metadata, $options);
    }
}
