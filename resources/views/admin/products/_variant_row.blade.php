<tr>
    <td>@if (! empty($v['id']))<input type="hidden" name="variants[{{ $i }}][id]" value="{{ $v['id'] }}">@endif<input type="hidden" name="variants[{{ $i }}][_delete]" value="{{ ! empty($v['_delete']) ? 1 : '' }}" data-delete @if (empty($v['id'])) disabled @endif><input name="variants[{{ $i }}][sku]" value="{{ $v['sku'] ?? '' }}" style="margin:0;min-width:110px" required></td>
    <td><input name="variants[{{ $i }}][variant_name]" value="{{ $v['variant_name'] ?? '' }}" style="margin:0;min-width:110px" required></td>
    <td><input name="variants[{{ $i }}][size]" value="{{ $v['size'] ?? '' }}" style="margin:0;width:70px"></td>
    <td><input name="variants[{{ $i }}][color]" value="{{ $v['color'] ?? '' }}" style="margin:0;width:90px"></td>
    <td><input type="number" min="0" name="variants[{{ $i }}][price]" value="{{ $v['price'] ?? '' }}" style="margin:0;width:110px" required></td>
    <td><input type="number" min="0" name="variants[{{ $i }}][stock]" value="{{ $v['stock'] ?? 0 }}" style="margin:0;width:80px" required></td>
    <td><input type="number" min="0" name="variants[{{ $i }}][weight_gram]" value="{{ $v['weight_gram'] ?? 0 }}" style="margin:0;width:80px"></td>
    <td><input type="checkbox" name="variants[{{ $i }}][is_active]" value="1" @checked(! empty($v['is_active'])) style="width:auto;margin:0"></td>
    <td><button type="button" class="lk dg" data-remove>Hapus</button></td>
</tr>
