@props(['name', 'variant' => 'general', 'label' => 'Layanan'])

<div class="service-visual service-visual--{{ $variant }}" aria-hidden="true">
    <span class="service-visual-orb service-visual-orb--one"></span>
    <span class="service-visual-orb service-visual-orb--two"></span>
    <span class="service-visual-cross service-visual-cross--one">+</span>
    <span class="service-visual-cross service-visual-cross--two">+</span>
    <span class="service-visual-icon"><x-icon :name="$name" :size="38" /></span>
    <span class="service-visual-badge"><x-icon name="shield" :size="15" /> {{ $label }}</span>
</div>
