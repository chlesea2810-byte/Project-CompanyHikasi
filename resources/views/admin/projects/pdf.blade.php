<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Perguruan</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 9pt;
            margin: 11pt;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            font-size: 9pt;
            color: #666;
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 5px 6px;
            text-align: left;
            vertical-align: top;
            word-wrap: break-word;
        }

        th {
            background-color: #f2f2f2;
            font-size: 9pt;
        }

        .img-thumb {
            width: 70px;
            height: 45px;
            object-fit: cover;
            display: block;
        }
    </style>
</head>
<body>
    <h2>Laporan Data Project</h2>
    <div class="subtitle">Tanggal Cetak : {{ date('d-m-Y') }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama</th>
                <th>Address</th>
                <th>Coach Name</th>
                <th>Member</th>
                <th>Achievement</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($projects as $index => $project)
                @php
                    $imagePath = $project->image
                        ? public_path('images/' . $project->image)
                        : null;
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        @if ($imagePath && file_exists($imagePath))
                            <img src="{{ $imagePath }}" alt="{{ $project->name }}" class="img-thumb">
                        @else
                            <span>-</span>
                        @endif
                    </td>
                    <td>{{ $project->name }}</td>
                    <td>{{ $project->address }}</td>
                    <td>{{ $project->coach_name }}</td>
                    <td>{{ $project->member_account ?? $project->member_count }}</td>
                    <td>{{ $project->achievement ?? $project->achievements }}</td>
                    <td>{{ $project->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>