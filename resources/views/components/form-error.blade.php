@props(['name'])

@error($name)
    <p {{ $attributes->merge(['style' => 'font-size:0.75rem; line-height:1.5; color:var(--danger-fg); margin-top:0.3rem;']) }}>{{ $message }}</p>
@enderror
