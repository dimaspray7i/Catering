<figure class="testimonial">
    @if ($testimonial->rating)
        <div class="stars" role="img" aria-label="Rating {{ $testimonial->rating }} dari 5">
            @for ($i = 1; $i <= 5; $i++)<x-icon name="star" @class(['off' => $i > $testimonial->rating]) />@endfor
        </div>
    @endif
    <blockquote>&ldquo;{{ $testimonial->content }}&rdquo;</blockquote>
    <figcaption>
        @if ($testimonial->photo)
            <img src="{{ $testimonial->imageUrl('photo') }}" alt="{{ $testimonial->name }}" width="46" height="46" loading="lazy">
        @else
            <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($testimonial->name, 0, 1)) }}</span>
        @endif
        <span><strong>{{ $testimonial->name }}</strong>@if ($testimonial->info)<small>{{ $testimonial->info }}</small>@endif</span>
    </figcaption>
</figure>
