@props(['size' => '24', 'class' => ''])

<span class="d-inline-flex align-items-center gap-2 {{ $class }}">
    <svg viewBox="0 0 32 32" fill="none" aria-hidden="true" style="width: {{ $size }}px; height: {{ $size }}px; flex-shrink: 0;">
        <path
            d="M3 9.5A3.5 3.5 0 0 1 6.5 6h6.2c.9 0 1.8.4 2.4 1.1l1.6 1.8c.4.4.9.6 1.4.6h7.4A3.5 3.5 0 0 1 29 13v10.5a3.5 3.5 0 0 1-3.5 3.5h-19A3.5 3.5 0 0 1 3 23.5v-14Z"
            fill="currentColor"
        />
        <path
            d="m11 18.2 3.3 3.3 6.7-7"
            stroke="var(--logo-check, var(--background))"
            stroke-width="2.6"
            stroke-linecap="round"
            stroke-linejoin="round"
        />
    </svg>
    <span class="font-display" style="font-size: 21px; line-height: 1; letter-spacing: -0.03em;">DossierClair</span>
</span>
