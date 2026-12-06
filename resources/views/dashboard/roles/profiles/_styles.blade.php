@push('styles')
<style>
    .role-input {
        display: block;
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        border: 2px solid #d1d5db;
        border-radius: 12px;
        background: #fff;
        color: #1f2937;
        font-size: 14px;
        line-height: 1.5;
        outline: none;
        transition: .2s ease;
    }

    .role-input:hover {
        border-color: #9ca3af;
    }

    .role-input:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, .12);
    }

    .role-input::placeholder {
        color: #9ca3af;
    }

    .role-label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 7px;
    }

    .role-section {
        padding: 18px;
        border: 1px solid #e5e7eb;
        border-radius: 15px;
        background: #fff;
    }

    .role-help {
        font-size: 12px;
        color: #6b7280;
        margin-top: 5px;
    }

    .role-error {
        font-size: 12px;
        color: #dc2626;
        margin-top: 5px;
    }
</style>
@endpush