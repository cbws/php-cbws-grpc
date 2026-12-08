<?php
// GENERATED CODE -- DO NOT EDIT!
// source: cbws/logging/v1alpha1/logging.proto

namespace Cbws\Grpc\Logging\V1alpha1;

use Cbws\Grpc\Transport\ExtGrpcTransport;
use Cbws\Grpc\Transport\Transport;
use Cbws\Grpc\Transport\UnaryCall;

/**
 * Writes and reads the log entries of a project.
 *
 * The same host also accepts log entries over the OpenTelemetry logs
 * protocol (OTLP) on gRPC, as an alternative to
 * [WriteLogEntries][cbws.logging.v1alpha1.LoggingService.WriteLogEntries].
 */
class LoggingServiceClient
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
     * Lists the logs of a project that have entries. Requires
     * `logging.cbws.xyz/Log/list` on the project.
     *
     * @return UnaryCall<\Cbws\Grpc\Logging\V1alpha1\ListLogsResponse>
     */
    public function ListLogs(\Cbws\Grpc\Logging\V1alpha1\ListLogsRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.logging.v1alpha1.LoggingService/ListLogs', $argument, \Cbws\Grpc\Logging\V1alpha1\ListLogsResponse::class, $metadata, $options);
    }

    /**
     * Writes log entries. Requires `logging.cbws.xyz/LogEntry/write` on the
     * project of each entry. Some logs are reserved for CBWS, and writing to
     * them fails with PERMISSION_DENIED.
     *
     * Without
     * [partial_success][cbws.logging.v1alpha1.WriteLogEntriesRequest.partial_success],
     * either every entry is written or none is.
     *
     * @return UnaryCall<\Cbws\Grpc\Logging\V1alpha1\WriteLogEntriesResponse>
     */
    public function WriteLogEntries(\Cbws\Grpc\Logging\V1alpha1\WriteLogEntriesRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.logging.v1alpha1.LoggingService/WriteLogEntries', $argument, \Cbws\Grpc\Logging\V1alpha1\WriteLogEntriesResponse::class, $metadata, $options);
    }

    /**
     * Lists the log entries of a project or of one log, in time order.
     * Requires `logging.cbws.xyz/LogEntry/list` on the project.
     *
     * Without a time condition in the
     * [filter][cbws.logging.v1alpha1.ListLogEntriesRequest.filter], only the
     * entries of the last hour are listed.
     *
     * @return UnaryCall<\Cbws\Grpc\Logging\V1alpha1\ListLogEntriesResponse>
     */
    public function ListLogEntries(\Cbws\Grpc\Logging\V1alpha1\ListLogEntriesRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.logging.v1alpha1.LoggingService/ListLogEntries', $argument, \Cbws\Grpc\Logging\V1alpha1\ListLogEntriesResponse::class, $metadata, $options);
    }
}
