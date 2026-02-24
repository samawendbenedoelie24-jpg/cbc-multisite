<form method="POST" action="{{ route('contact.send') }}">
    @csrf

    <input type="text" name="name" placeholder="Votre nom" required>

    <input type="email" name="email" placeholder="Votre email" required>

    <textarea name="message" rows="6" placeholder="Votre message" required></textarea>

    <button type="submit">Envoyer</button>
</form>
