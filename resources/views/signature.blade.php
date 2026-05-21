<style>
    button {
        margin-top: 1rem;
        padding: 5px 8px;
    }
</style>
<div>
    @if (!$contract->hasBeenSigned())
        <form action="{{ $contract->getSignatureRoute() }}" method="POST">
            @csrf
            <div style="text-align: center">
                <x-creagia-signature-pad :clearName="$clearName" :submitName="$submitName"/>
            </div>
        </form>
        <script src="{{ asset('vendor/sign-pad/sign-pad.min.js') }}"></script>
    @endif
</div>
