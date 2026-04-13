<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journalist Profile - {{ $journalist->full_name }}</title>
    <style>
        @page { margin: 1.5cm; }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.6;
        }

        /* Header Section */
        .header {
            border-bottom: 2px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .profile-table {
            width: 100%;
            border: none;
        }

        .profile-photo-container {
            width: 120px;
            vertical-align: top;
        }

        .profile-photo {
            width: 110px;
            height: 110px;
            border-radius: 8px;
            border: 2px solid #e5e7eb;
            object-fit: cover;
        }

        .profile-info {
            vertical-align: middle;
            padding-left: 20px;
        }

        .profile-info h1 {
            margin: 0;
            color: #1e40af;
            font-size: 24px;
            text-transform: uppercase;
        }

        .profile-info p {
            margin: 5px 0;
            font-size: 14px;
            color: #4b5563;
            font-weight: bold;
        }

        /* Information Grid */
        .section-title {
            background-color: #f3f4f6;
            padding: 8px 12px;
            font-weight: bold;
            color: #1e40af;
            text-transform: uppercase;
            border-left: 4px solid #2563eb;
            margin: 20px 0 10px 0;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 10px;
            border-bottom: 1px solid #f3f4f6;
        }

        .label {
            font-weight: bold;
            color: #6b7280;
            width: 35%;
        }

        .value {
            color: #111827;
            font-weight: 500;
        }

        /* Status Badge */
        .badge {
            padding: 3px 10px;
            border-radius: 99px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-active { background-color: #dcfce7; color: #166534; }
        .status-pending { background-color: #fef9c3; color: #854d0e; }

        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            font-size: 9px;
            color: #9ca3af;
            text-align: center;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    <div class="header">
        <table class="profile-table">
            <tr>
                <td class="profile-photo-container">
                    @php
                        $photoPath = is_array($journalist->photo) ? head($journalist->photo) : $journalist->photo;
                        $fullPath = public_path('storage/' . $photoPath);
                    @endphp

                    @if($photoPath && file_exists($fullPath))
                        <img src="{{ $fullPath }}" class="profile-photo">
                    @else
                        <div style="width: 110px; height: 110px; background-color: #f3f4f6; border: 1px solid #ddd; text-align: center; line-height: 110px; color: #9ca3af;">No Photo</div>
                    @endif
                </td>
                <td class="profile-info">
                    <h1>{{ $journalist->full_name }}</h1>
                    <p>{{ $journalist->position ?? 'Journalist' }}</p>
                    <span class="badge {{ $journalist->status === 'active' ? 'status-active' : 'status-pending' }}">
                        {{ $journalist->status }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <div class="section-title">Personal & Professional Details</div>
    <table class="info-table">
        <tr>
            <td class="label">Press Card Number</td>
            <td class="value">{{ $journalist->press_card_number ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Gender</td>
            <td class="value">{{ ucfirst($journalist->gender) }}</td>
        </tr>
        <tr>
            <td class="label">
                Media {{ $journalist->mediaHouses->count() > 1 ? 'Houses' : 'House' }}
            </td>
            <td class="value">
                {{ $journalist->mediaHouses->pluck('name')->implode(', ') }}
            </td>
        </tr>
        <tr>
            <td class="label">Specialization</td>
            <td class="value">{{ $journalist->specialization }}</td>
        </tr>
    </table>

    <div class="section-title">Contact Information</div>
    <table class="info-table">
        <tr>
            <td class="label">Email Address</td>
            <td class="value">{{ $journalist->email }}</td>
        </tr>
        <tr>
            <td class="label">Phone Number</td>
            <td class="value">{{ $journalist->phone }}</td>
        </tr>
        <tr>
            <td class="label">Operation Location</td>
            <td class="value">
                <span>{{ $journalist->district->name}}</span>,
                <span>{{ $journalist->sector->name}}</span>
            </td>
        </tr>
    </table>
    <div class="section-title">Bio</div>
    <table class="info-table">
        <tr>
            <td class="">{!! $journalist->bio !!}</td>
        </tr>
    </table>
    @if(filled($journalist->disability_inclusion_info))
        <div class="section-title">Disability Inclusion</div>
        <table class="info-table" style="margin-bottom: 20px;">
            <tr>
                <td class="" style="width: 100%; border: none;">
                    {!! $journalist->disability_inclusion_info !!}
                </td>
            </tr>
        </table>
    @endif

    <div class="footer">
        Generated on {{ $printDate }} (Kigali Time) <br>
        ARJ Dashboard - Official Journalist Profile.
    </div>

</body>
</html>