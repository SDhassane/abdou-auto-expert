<p>Bonjour {{ $user->name }},</p>
<p>Cliquez sur ce lien pour vous connecter (valable 15 minutes) :</p>
<p>
    <a href="{{ url('/magic-login/' . $token) }}">
        Me connecter maintenant
    </a>
</p>
<p>Si vous n'êtes pas à l'origine de cette demande, ignorez cet email.</p>