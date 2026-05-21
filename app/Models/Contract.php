<?php

namespace App\Models;

use Creagia\LaravelSignPad\Concerns\RequiresSignature;
use Creagia\LaravelSignPad\Contracts\CanBeSigned;
use Creagia\LaravelSignPad\Contracts\ShouldGenerateSignatureDocument;
use Creagia\LaravelSignPad\SignatureDocumentTemplate;
use Creagia\LaravelSignPad\SignaturePosition;
use Creagia\LaravelSignPad\Templates\PdfDocumentTemplate;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contract extends Model implements CanBeSigned, ShouldGenerateSignatureDocument
{
    use HasFactory, SoftDeletes, RequiresSignature;

	public function contract_type()
	{
		return $this->belongsTo(ContractType::class);
	}
	public function user()
	{
		return $this->belongsTo(User::class);
	}

    public function sign(bool $is_signed = true) {
        $this->is_signed = $is_signed;
        $this->save();

        return true;
    }

    public function getSignatureDocumentTemplate(): SignatureDocumentTemplate
    {
        return new SignatureDocumentTemplate(
            outputPdfPrefix: 'document', // optional
            template: new PdfDocumentTemplate(storage_path('app/public/' . basename($this->file_url))),
            signaturePositions: [
                 new SignaturePosition(
                     signaturePage: 3,
                     signatureX: 120,
                     signatureY: 200,
                 ),
            ]
        );
    }
}
