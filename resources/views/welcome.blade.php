<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <title>Planeten</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; padding: 24px; }
    table { border-collapse: collapse; width: 100%; max-width: 900px; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
    th { background: #f5f5f5; }
    h1 { margin-bottom: 16px; }
  </style>
</head>
<body>
  <h1>Planeten</h1>

  @if(isset($planets) && $planets->count())
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Naam</th>
          <th>Omschrijving</th>
          <th>Diameter (km)</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($planets as $p)
          <tr>
            <td>{{ $p->id }}</td>
            <td><strong>{{ $p->name }}</strong></td>
            <td>{{ $p->description }}</td>
            <td>{{ number_format($p->size_in_km, 0, ',', '.') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @else
    <p>Geen planeten gevonden.</p>
  @endif
</body>
</html>
