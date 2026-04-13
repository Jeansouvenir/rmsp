<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journalists Report</title>
    <style>
        @page {
            margin: 1cm;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.5;
        }

        /* Header Styling */
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 10px;
        }

        .header h1 {
            margin: 0;
            color: #1e40af;
            text-transform: uppercase;
            font-size: 22px;
        }

        .meta-info {
            font-size: 10px;
            color: #666;
            margin-top: 5px;
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th {
            background-color: #2563eb;
            color: white;
            text-align: left;
            padding: 10px;
            text-transform: uppercase;
            font-size: 11px;
        }

        td {
            padding: 8px 10px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: top;
        }

        tr:nth-child(even) {
            background-color: #f9fafb;
        }

        /* Status Badge Styling */
        .badge {
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-active { background-color: #dcfce7; color: #166534; }
        .status-pending { background-color: #fef9c3; color: #854d0e; }

        /* Footer */
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            font-size: 9px;
            color: #9ca3af;
            text-align: right;
            border-top: 1px solid #e5e7eb;
            padding-top: 5px;
        }

        /* Page Break Prevention */
        table { page-break-inside: auto; }
        tr { page-break-inside: avoid; page-break-after: auto; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Journalist Profiles Report</h1>
        <div class="meta-info">
            Generated on: <strong>{{ $printDate }}</strong> (Kigali Time)
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Photo</th>
                <th>Full Name</th>
                <th>Gender</th>
                <th>Email / Phone</th>
                <th>Press Card Number</th>
            </tr>
        </thead>
        <tbody>
            @forelse($journalists as $index => $journalist)
                <tr>
                    <td class="value"><strong style="font-weight: 600; font-size: 16px;">{{ $index + 1 }}</strong></td>
                    <td style="width: 80px; text-align: center;">
                        @php
                            // 1. Get the raw path from the database
                            $photoPath = is_array($journalist->photo) ? head($journalist->photo) : $journalist->photo;
                            
                            // 2. Define the full system path to the image in the public storage
                            $fullPath = public_path('storage/' . $photoPath);
                        @endphp

                        @if($photoPath && file_exists($fullPath))
                            <img src="{{ $fullPath }}" 
                                style="width: 60px; height: 60px; object-fit: contain; border-radius: 50px; border: 1px solid #ddd;">
                        @else
                            <div style="width: 60px; height: 60px; background-color: #f3f4f6; border: 1px solid #ddd; line-height: 60px; font-size: 10px; color: #9ca3af;">
                                No Photo
                            </div>
                        @endif
                    </td>
                    <td style="font-weight: bold;">{{ $journalist->full_name }}</td>
                    <td style="font-weight: bold;">{{ ucfirst($journalist->gender) }}</td>
                    <td>
                        {{ $journalist->email }}<br>
                        <small>{{ $journalist->phone }}</small>
                    </td>
                    <td>{{ $journalist->press_card_number }}</td>
                    <td>{{ ucfirst($journalist->position) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px;">No journalist profiles found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        ARJ Dashboard - Confidential Report - Page <script type="text/php">
            if ( isset($pdf) ) {
                $font = $fontMetrics->get_font("Arial, Helvetica, sans-serif", "normal");
                $size = 9;
                $pageText = $PAGE_NUM . " of " . $PAGE_COUNT;
                $y = 820; // adjust position
                $x = 520; // adjust position
                $pdf->text($x, $y, $pageText, $font, $size);
            }
        </script>
    </div>

</body>
</html>