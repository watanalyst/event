<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Etiqueta</title>

  <style>
    /* ETIQUETA: 6,0cm x 1,8cm */
    @page { size: 60mm 18mm; margin: 0; }

    html, body {
      width: 60mm;
      height: 18mm;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, sans-serif;
    }

    .wrap {
      width: 60mm;
      height: 18mm;
      box-sizing: border-box;
      padding: 1.5mm;
      overflow: hidden;
    }

    /* PERFIL (ANTES DO NOME) */
    .profile {
      font-size: 9pt;
      font-weight: 700;
      line-height: 1.05;
      text-transform: uppercase;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    /* NOME */
    .name {
      margin-top: 0.3mm;
      font-size: 13pt;
      font-weight: 800;
      line-height: 1.05;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    /* CIDADE */
    .city {
      margin-top: 0.5mm;
      font-size: 10pt;
      font-weight: 700;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    @media print {
      body {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
    }
  </style>
</head>

<body>
  <div class="wrap">

    {{-- PERFIL (ANTES DO NOME) --}}
    <div class="profile">
      {{ $attendee->participant_profile }}
    </div>


    {{-- NOME --}}
    <div class="name">
      {{ $attendee->name }}
    </div>

    {{-- CIDADE --}}
    <div class="city">
      {{ $attendee->city_name }}-{{ $attendee->state_uf }}
    </div>

  </div>

  <script>
    window.onload = () => {
      window.print();
      setTimeout(() => window.close(), 300);
    };
  </script>
</body>
</html>
