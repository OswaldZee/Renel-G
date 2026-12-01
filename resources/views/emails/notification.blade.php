<div style="margin:0;background:#f5f5f5;padding:32px 16px;font-family:Arial,sans-serif;color:#333333">
    <div style="max-width:620px;margin:0 auto;background:#fff;border:1px solid #f5f5f5">
        <div style="background:#333333;padding:24px 32px;color:#fff"><p style="margin:0;color:#ff8a00;font-size:11px;letter-spacing:2px;text-transform:uppercase">Renel Ghana Foundation</p><h1 style="margin:12px 0 0;font-family:Georgia,serif;font-size:25px;font-weight:normal">{{ $title }}</h1></div>
        <div style="padding:28px 32px"><p style="font-size:15px;line-height:1.7">{{ $body ?? 'Thank you for contacting Renel Ghana Foundation.' }}</p>
            @if(!empty($details))<table role="presentation" style="width:100%;border-collapse:collapse;margin-top:18px">@foreach($details as $label => $value)<tr><td style="width:36%;border-top:1px solid #eee;padding:10px 4px;color:#666666;font-size:13px;vertical-align:top">{{ $label }}</td><td style="border-top:1px solid #eee;padding:10px 4px;color:#333333;font-size:13px;word-break:break-word">@if($label === 'Unsubscribe')<a href="{{ $value }}" style="color:#ff8a00">Unsubscribe from updates</a>@else{{ $value }}@endif</td></tr>@endforeach</table>@endif
            <p style="margin:26px 0 0;color:#666666;font-size:13px;line-height:1.7">With respect,<br><strong style="color:#333333">Renel Ghana Foundation</strong></p></div>
        <div style="border-top:1px solid #eee;padding:16px 32px;color:#666666;font-size:11px">This message was sent from the Renel Ghana Foundation website.</div>
    </div>
</div>
