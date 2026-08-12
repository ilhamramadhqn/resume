{{-- Icon shown is the theme the button switches TO; visibility is handled in CSS. --}}
<button type="button" data-theme-toggle class="icon-button" aria-label="Switch colour theme" title="Switch colour theme">
    <svg data-icon-to-dark class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M20.5 14.2A8.5 8.5 0 1 1 9.8 3.5a7 7 0 0 0 10.7 10.7Z"/>
    </svg>
    <svg data-icon-to-light class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
        <circle cx="12" cy="12" r="4.2" stroke-width="1.7"/>
        <path stroke-linecap="round" stroke-width="1.7" d="M12 2.6v2.2M12 19.2v2.2M21.4 12h-2.2M4.8 12H2.6M18.6 5.4 17 7M7 17l-1.6 1.6M18.6 18.6 17 17M7 7 5.4 5.4"/>
    </svg>
</button>
