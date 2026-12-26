<x-layouts.guest>
    <div class="min-vh-100 d-flex flex-column align-items-center justify-content-center p-3 p-sm-4 bg-body-tertiary">
        <div class="w-100" style="max-width: 440px;">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-body">
                <div class="card-body p-4 p-sm-5 text-center">
                    <!-- Brand & Status Icon -->
                    <div class="d-inline-flex align-items-center gap-3 px-3 py-2 rounded-pill bg-warning-subtle border border-warning-subtle mb-4">
                        <a href="{{ url('/') }}" class="d-inline-flex align-items-center text-decoration-none">
                            <img src="@logoPath" alt="{{ config('app.name') }}" width="28" height="28" class="img-fluid" />
                        </a>
                        <div class="vr bg-warning opacity-25" style="height: 22px;"></div>
                        <span class="text-warning-emphasis d-inline-flex align-items-center justify-content-center">
                            <x-tabler-alert-triangle width="22" height="22" stroke-width="1.75" />
                        </span>
                    </div>

                    <!-- Status Code & Copy -->
                    <div class="mb-4">
                        <div class="display-4 fw-bold lh-1 text-warning-emphasis mb-2" style="letter-spacing: -0.04em;">
                            500
                        </div>
                        <h1 class="h5 fw-bold text-body mb-2">
                            {{ __('ui/errors.oops') }}
                        </h1>
                        <p class="text-body-secondary small mb-0 mx-auto" style="max-width: 320px;">
                            {{ __('ui/errors.500') }}
                        </p>
                    </div>

                    <!-- Primary Action -->
                    <x-link
                        href="{{ route('dashboard') }}"
                        class="btn btn-primary w-100 py-2 px-4 rounded-3 fw-medium shadow-sm d-inline-flex align-items-center justify-content-center gap-2"
                        :label="__('ui/errors.take_me_home')"
                        icon="tabler-arrow-left"
                        :icon-config="['width' => 18, 'height' => 18]"
                    />
                </div>
            </div>
        </div>
    </div>
</x-layouts.guest>
