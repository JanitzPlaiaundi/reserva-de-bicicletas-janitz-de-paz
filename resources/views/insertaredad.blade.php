<form action="{{ route('verificar.edad') }}" method="POST">
    @csrf
    @method('PATCH')
    <input type="number" name="edad" id="edad" placeholder="Introduce tu edad" required>
    <button type="submit">Enviar</button>
</form>