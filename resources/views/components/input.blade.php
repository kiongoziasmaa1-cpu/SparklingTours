@props(['name','label','type'=>'text','value'=>'','required'=>false,'hint'=>'','togglePassword'=>false])
@php($key=str_replace(['[',']'],['.',''],$name))
<div class="mb-3">
    <label class="form-label" for="field-{{str_replace('.','-',$key)}}">{{$label}}@if($required)<span aria-hidden="true"> *</span>@endif</label>
    @if($togglePassword)<div class="input-group">@endif
    <input id="field-{{str_replace('.','-',$key)}}" name="{{$name}}" type="{{$type}}" value="{{old($key,$value)}}" @required($required) {{$attributes->class(['form-control','is-invalid'=>$errors->has($key)])}}>
    @if($togglePassword)
        <button class="btn btn-outline-secondary" type="button" data-password-toggle aria-label="Show password" aria-pressed="false" title="Show password">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" aria-hidden="true"><path d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6S2 12 2 12Z" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.7"/></svg>
        </button>
    </div>
    @endif
    @if($hint)<div class="form-text">{{$hint}}</div>@endif
    @error($key)<div class="invalid-feedback @if($togglePassword) d-block @endif">{{$message}}</div>@enderror
</div>
