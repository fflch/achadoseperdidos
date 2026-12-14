@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{!! $error !!}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Override intencional do sistema: aceita tanto "alert-success" (padrão do tema)
     quanto "success" (chaves usadas pelos controllers deste sistema). --}}
<div class="flash-message">
    @foreach (['danger', 'warning', 'success', 'info'] as $msg)
        @php $key = Session::has('alert-' . $msg) ? 'alert-' . $msg : (Session::has($msg) ? $msg : null); @endphp
        @if ($key)
            <p class="alert alert-{{ $msg }}">{!! Session::get($key) !!}
                <a href="#" class="close" data-dismiss="alert" aria-label="fechar">&times;</a>
            </p>
        @endif
    @endforeach
</div>
