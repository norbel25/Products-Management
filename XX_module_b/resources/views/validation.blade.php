<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GTIN Bulk Verification</title>
    <style>
        body {
            font-family: sans-serif;
            padding: 20px;
            max-width: 640px;
            margin: 0 auto;
        }
        textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 8px;
            font-family: monospace;
        }
        button {
            margin-top: 10px;
            padding: 8px 16px;
        }
        .results {
            margin-top: 24px;
            border: 1px solid #ccc;
            padding: 16px;
        }
        .all-valid {
            text-align: center;
            margin-bottom: 16px;
            color: #15803d;
            font-weight: bold;
        }
        .tick {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background-color: #22c55e;
            color: white;
            font-size: 16px;
            margin-bottom: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border-bottom: 1px solid #eee;
            padding: 8px;
            text-align: left;
        }
    </style>
</head>
<body>
    <h1>GTIN Bulk Verification</h1>

    <form action="/XX_module_b/validation" method="POST">
        @csrf
        <label for="gtins">Enter GTIN numbers (one per line):</label><br><br>
        <textarea name="gtins" id="gtins" rows="6" placeholder="37900123458228&#10;03000123456789">{{ $rawInput }}</textarea>
        <br>
        <button type="submit">Verify GTINs</button>
    </form>

    @if ($results !== null)
        <div class="results">
            @if ($allValid)
                <div class="all-valid">
                    <div class="tick" aria-hidden="true">&#10004;</div>
                    <div>All valid</div>
                </div>
            @endif

            @if (count($results) === 0)
                <p>No GTIN numbers entered.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>GTIN</th>
                            <th>Result</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($results as $row)
                            <tr>
                                <td>
                                    @if ($row['valid'])
                                        <a href="/XX_module_b/01/{{ $row['gtin'] }}">{{ $row['gtin'] }}</a>
                                    @else
                                        {{ $row['gtin'] }}
                                    @endif
                                </td>
                                <td style="color: {{ $row['valid'] ? '#15803d' : '#b91c1c' }}; font-weight: bold;">
                                    {{ $row['valid'] ? 'Valid' : 'Invalid' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    @endif
</body>
</html>
