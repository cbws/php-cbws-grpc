<?php
// GENERATED CODE -- DO NOT EDIT!
// source: cbws/billing/v1alpha1/billing_info_service.proto

namespace Cbws\Grpc\Billing\V1alpha1;

use Cbws\Grpc\Transport\ExtGrpcTransport;
use Cbws\Grpc\Transport\Transport;
use Cbws\Grpc\Transport\UnaryCall;

/**
 * Manages which billing account an organization, folder, or project is explicitly billed
 * against, and resolves what a project is actually billed against once inheritance from its
 * folders and organization is taken into account. See
 * [BillingInfo][cbws.billing.v1alpha1.BillingInfo].
 */
class BillingInfoServiceClient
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
     * Gets the billing info explicitly set on an organization, folder, or project. Returns
     * NOT_FOUND for a folder or project with none set - call
     * [ResolveBillingInfo][cbws.billing.v1alpha1.BillingInfoService.ResolveBillingInfo] for what a
     * project is actually billed against once inheritance is taken into account.
     *
     * @return UnaryCall<\Cbws\Grpc\Billing\V1alpha1\BillingInfo>
     */
    public function GetBillingInfo(\Cbws\Grpc\Billing\V1alpha1\GetBillingInfoRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.billing.v1alpha1.BillingInfoService/GetBillingInfo', $argument, \Cbws\Grpc\Billing\V1alpha1\BillingInfo::class, $metadata, $options);
    }

    /**
     * Sets the billing account an organization, folder, or project is explicitly billed against,
     * creating the billing info if none was set yet. An organization's billing info can be
     * replaced but never removed - see
     * [DeleteBillingInfo][cbws.billing.v1alpha1.BillingInfoService.DeleteBillingInfo].
     *
     * @return UnaryCall<\Cbws\Grpc\Longrunning\Operation>
     */
    public function UpdateBillingInfo(\Cbws\Grpc\Billing\V1alpha1\UpdateBillingInfoRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.billing.v1alpha1.BillingInfoService/UpdateBillingInfo', $argument, \Cbws\Grpc\Longrunning\Operation::class, $metadata, $options);
    }

    /**
     * Removes the billing info explicitly set on a folder or project, so it goes back to resolving
     * from its parent. Refused with FAILED_PRECONDITION for an organization, which must always
     * resolve to an explicit billing account.
     *
     * @return UnaryCall<\Cbws\Grpc\Longrunning\Operation>
     */
    public function DeleteBillingInfo(\Cbws\Grpc\Billing\V1alpha1\DeleteBillingInfoRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.billing.v1alpha1.BillingInfoService/DeleteBillingInfo', $argument, \Cbws\Grpc\Longrunning\Operation::class, $metadata, $options);
    }

    /**
     * Resolves what a project is actually billed against: its own billing info if it has one,
     * otherwise the nearest explicit billing info on an ancestor folder, otherwise its
     * organization's.
     *
     * @return UnaryCall<\Cbws\Grpc\Billing\V1alpha1\ResolveBillingInfoResponse>
     */
    public function ResolveBillingInfo(\Cbws\Grpc\Billing\V1alpha1\ResolveBillingInfoRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.billing.v1alpha1.BillingInfoService/ResolveBillingInfo', $argument, \Cbws\Grpc\Billing\V1alpha1\ResolveBillingInfoResponse::class, $metadata, $options);
    }
}
