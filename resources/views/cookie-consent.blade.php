<!-- resources/views/cookie-consent.blade.php -->
<style>
    .cookie-consent-wrap {
        text-align: center;
        position: fixed;
        background: black;
        color: white;
        width: 100%;
        bottom: 0;
        z-index: 4000;
        padding: 10px;
    }
    #accept-cookies {
        background-color: blue;
    }
</style>

<!-- Hidden by default -->
<div class="cookie-consent-wrap" style="display:none;">
    <p class="text-white">
        This website uses cookies to ensure you get the best experience.
        {{-- <button style="background:black; color:white;" type="button"
            data-bs-toggle="modal" data-bs-target="#exampleModalfreeTerms">
            Privacy Policy, Terms & Conditions
        </button> --}}
    </p>

    <button id="accept-cookies" class="btn btn-primary px-3">Accept Cookies</button>
    <button id="cancel-cookies" class="btn btn-danger px-3">Cancel</button>
</div>
