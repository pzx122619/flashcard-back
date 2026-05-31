<!DOCTYPE html>
<html lang="en">
<body>
<p>Witaj {{ $userName }},</p>
<p>Kliknij poniższy link, aby potwierdzić swój adres e-mail:</p>
<p><a href="{{ $verificationUrl }}">{{ $verificationUrl }}</a></p>
</body>
</html>
