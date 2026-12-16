@props(['userRequest'])

@php
    $kycUser = $userRequest->user;
    $kycMeta = is_array($userRequest->meta) ? $userRequest->meta : [];
    $kycField = static function (string $key, mixed $fallback = null) use ($kycMeta): string {
        $value = $kycMeta[$key] ?? $fallback;

        return is_string($value) && trim($value) !== '' ? $value : 'Not provided';
    };
    $documentType = $kycField('document_type', $kycUser?->kyc_document_type);
    $documentNumber = $kycField('document_number', $kycUser?->kyc_document_number);
    $document = $documentType !== 'Not provided' || $documentNumber !== 'Not provided'
        ? trim($documentType.' '.$documentNumber)
        : 'Not provided';
    $submittedAt = $kycField('submitted_at', $userRequest->created_at?->format('M d, Y h:i A'));
    $approvedAt = $userRequest->status === 'accepted'
        ? ($userRequest->reviewed_at?->format('M d, Y h:i A') ?? 'Approved')
        : 'Not provided';
    $kycRows = [
        'Legal name' => $kycField('legal_name', $kycUser?->kyc_legal_name),
        'Date of birth' => $kycField('date_of_birth', $kycUser?->kyc_date_of_birth?->toDateString()),
        'Nationality' => $kycField('nationality', $kycUser?->kyc_nationality),
        'Occupation' => $kycField('occupation', $kycUser?->kyc_occupation),
        'Source of funds' => $kycField('source_of_funds', $kycUser?->kyc_source_of_funds),
        'Address' => $kycField('address', $kycUser?->kyc_address),
        'Document' => $document,
        'Document expiry' => $kycField('document_expiry', $kycUser?->kyc_document_expiry?->toDateString()),
        'Submitted' => $submittedAt,
        'Approved' => $approvedAt,
    ];
    $kycDocuments = [
        'Front' => $kycField('document_front', $kycUser?->kyc_document_front_path),
        'Back' => $kycField('document_back', $kycUser?->kyc_document_back_path),
        'Selfie' => $kycField('selfie', $kycUser?->kyc_selfie_path),
    ];
@endphp

<div class="mt-3 rounded-xl border border-[#FF1493]/20 bg-[#FF1493]/5 p-3" {{ $attributes }}>
    <p class="text-[10px] font-bold uppercase tracking-wider text-[#FF1493]">KYC details</p>
    <dl class="mt-2 grid gap-x-4 gap-y-1.5 text-xs text-slate-600 sm:grid-cols-2">
        @foreach ($kycRows as $label => $value)
            <div class="flex min-w-0 gap-2">
                <dt class="shrink-0 font-semibold text-slate-500">{{ $label }}:</dt>
                <dd class="min-w-0 break-words text-slate-700">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    @if (collect($kycDocuments)->filter(fn (string $path): bool => $path !== 'Not provided')->isNotEmpty())
        <div class="mt-3 flex flex-wrap gap-2 border-t border-[#FF1493]/20 pt-3">
            @foreach ($kycDocuments as $label => $path)
                @if ($path !== 'Not provided')
                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($path) }}" target="_blank" rel="noopener" class="rounded-lg border border-[#FF1493]/30 bg-white px-3 py-1.5 text-xs font-semibold text-[#FF1493] transition hover:bg-[#FF1493] hover:text-white">View {{ $label }}</a>
                @endif
            @endforeach
        </div>
    @endif
</div>
