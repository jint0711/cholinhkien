@props(['url'])
<tr>
    <td class="header">
        <a href="{{ $url }}" style="display:inline-block;">
            <br />
            {{ $slot }}
        </a>
    </td>
</tr>