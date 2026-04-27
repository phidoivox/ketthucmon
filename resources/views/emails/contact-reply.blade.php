<x-mail::message>
# Xin chào {{ $contact->name }},

Cảm ơn bạn đã liên hệ với TOTA Collection. Chúng tôi đã nhận được yêu cầu của bạn về:
*"{{ $contact->message }}"*

Dưới đây là phản hồi từ đội ngũ hỗ trợ của chúng tôi:

<x-mail::panel>
{{ $reply }}
</x-mail::panel>

Nếu bạn có thêm bất kỳ câu hỏi nào, vui lòng phản hồi lại email này hoặc liên hệ với chúng tôi qua số điện thoại hỗ trợ.

Trân trọng,<br>
{{ config('app.name') }}
</x-mail::message>
