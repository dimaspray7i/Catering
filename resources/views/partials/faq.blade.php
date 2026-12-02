{{-- FAQ accordion (native <details>, works without JavaScript). --}}
<div class="faq" data-accordion data-stagger>
    @foreach ($faqs as $faq)
        <details @if ($loop->first) open @endif>
            <summary>{{ $faq->question }}<span class="faq__icon" aria-hidden="true"><x-icon name="chevron-down" /></span></summary>
            <div class="faq__answer">
                @foreach (\App\Support\Text::paragraphs($faq->answer) as $paragraph)<p>{{ $paragraph }}</p>@endforeach
            </div>
        </details>
    @endforeach
</div>
