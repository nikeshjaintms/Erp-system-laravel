@php
    $rawTime = old($name, $value ?? '');
    $normalizedTime = '';
    if (is_string($rawTime) && trim($rawTime) !== '') {
        try {
            $normalizedTime = \Carbon\Carbon::parse(trim($rawTime))->format('H:i');
        } catch (\Throwable $e) {
            $normalizedTime = '';
        }
    }
@endphp
<input type="time"
       name="{{ $name }}"
       @if(!empty($id)) id="{{ $id }}" @endif
       step="60"
       class="form-control form-control-sm font-monospace erp-time-picker @error($name) is-invalid @enderror"
       value="{{ $normalizedTime }}"
       onclick="try { if (typeof this.showPicker === 'function') { this.showPicker(); } } catch (e) {}">
