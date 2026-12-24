<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated FURS Internal Act API resource (@generated). DO NOT EDIT. */
final class FursInternalActResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Download FURS internal act PDF (GET /fiscalization/furs/internal-act/report.pdf)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function generateFursInternalActPdf(RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/fiscalization/furs/internal-act/report.pdf', ['expected' => 'binary', 'options' => $options]);
    }

    /**
     * Download FURS internal act DOCX (GET /fiscalization/furs/internal-act/report.docx)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function generateFursInternalActDocx(RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/fiscalization/furs/internal-act/report.docx', ['expected' => 'binary', 'options' => $options]);
    }

}
