{{-- One WhatsApp contact as a contact-list row: who it is, what it is for, and the number. --}}
@props(['contact', 'description' => true])
@if ($contact->isConfigured())
    <li class="wa-contact">
        <span class="icon-circle"><x-icon name="whatsapp" /></span>
        <div>
            <strong>{{ $contact->title() ?? 'WhatsApp' }}</strong>
            <a href="{{ $contact->link() }}"{!! $contact->linkAttributes() !!}>{{ $contact->displayNumber() }}</a>
            @if ($description && $contact->description())<span class="wa-contact__desc">{{ $contact->description() }}</span>@endif
        </div>
    </li>
@endif
