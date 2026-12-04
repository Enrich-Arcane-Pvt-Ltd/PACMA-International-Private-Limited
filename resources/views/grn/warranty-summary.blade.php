@foreach ($product->productWarrantySerial as $index => $serialWarranty)
    <div class="border rounded p-3 mb-3 bg-white shadow-sm">
        <span class="badge badge-primary mb-3">{{ __('Unit') }} #{{ $index + 1 }}</span>
        <div class="row">
            <div class="col-12">
                <label class="font-weight-bold">{{ __('Serial Number / Color') }}</label>
                <p class="mb-0">{{ $serialWarranty->serial_number ?: __('Not recorded') }}</p>
            </div>
        </div>
    </div>
@endforeach
