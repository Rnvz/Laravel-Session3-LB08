<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Materialize (CDN)</title>

  <!-- Materialize CSS CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">

  <!-- Materialize JS + Dependency (untuk komponen interaktif) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js" defer></script>
</head>
<body class="container">

  <h3 class="blue-text center-align">Form Pendaftaran</h3>

  <form action="{{ route('form-materialize.submit') }}" method="POST">
    @csrf

    <div class="input-field">
      <input id="name" type="text" name="name" required>
      <label for="name">Nama</label>
    </div>

    <div class="input-field">
      <input id="email" type="email" name="email" required>
      <label for="email">Email</label>
    </div>

    <div class="input-field">
      <input id="password" type="password" name="password" required>
      <label for="password">Password</label>
    </div>

    <button type="submit" class="btn waves-effect waves-light blue">
      Kirim
    </button>
  </form>

</body>
</html>
