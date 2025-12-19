<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>

    <b>ID: </b>{{ $id }} <br>
    <b>Username: </b>{{ $username }}

    @if ($username === "Anum" || $username === "Aasiya")
    <h5>Verified User</h5>
    @elseif ($username === "Guest")
    <h5>No username found.</h5>
    @endif

    
    @unless ($role == "admin")
        <h5>User</h5>
    @endunless


    @php
$countryList = [
    "AF" => "Afghanistan",
    "AL" => "Albania",
    "DZ" => "Algeria",
    "AS" => "American Samoa",
    "AD" => "Andorra",
    "AO" => "Angola",
    "AI" => "Anguilla",
    "AQ" => "Antarctica",
    "AR" => "Argentina",
    "AM" => "Armenia",
    "AW" => "Aruba",
    "AU" => "Australia",
    "AT" => "Austria",
    "AZ" => "Azerbaijan",
    "BH" => "Bahrain",
    "BD" => "Bangladesh",
    "BB" => "Barbados",
    "BY" => "Belarus",
    "BE" => "Belgium",
    "BZ" => "Belize",
    "BJ" => "Benin",
    "BM" => "Bermuda",
    "BT" => "Bhutan",
    "BO" => "Bolivia, Plurinational State of",
    "BA" => "Bosnia and Herzegovina",
    "BW" => "Botswana",
    "BR" => "Brazil",
    "BN" => "Brunei Darussalam",
    "BG" => "Bulgaria",
    "KH" => "Cambodia",
    "CM" => "Cameroon",
    "CA" => "Canada",
    "CL" => "Chile",
    "CN" => "China",
    "CO" => "Colombia",
    "CD" => "Congo, The Democratic Republic of the",
    "CR" => "Costa Rica",
    "HR" => "Croatia",
    "CU" => "Cuba",
    "CY" => "Cyprus",
    "CZ" => "Czechia",
    "DK" => "Denmark",
    "DO" => "Dominican Republic",
    "EC" => "Ecuador",
    "EG" => "Egypt",
    "SV" => "El Salvador",
    "EE" => "Estonia",
    "ET" => "Ethiopia",
    "FJ" => "Fiji",
    "FI" => "Finland",
    "FR" => "France",
    "DE" => "Germany",
    "GH" => "Ghana",
    "GR" => "Greece",
    "GL" => "Greenland",
    "GT" => "Guatemala",
    "GN" => "Guinea",
    "HT" => "Haiti",
    "HN" => "Honduras",
    "HK" => "Hong Kong",
    "HU" => "Hungary",
    "IN" => "India",
    "ID" => "Indonesia",
    "IR" => "Iran, Islamic Republic of",
    "IQ" => "Iraq",
    "IE" => "Ireland",
    "IL" => "Israel",
    "IT" => "Italy",
    "JM" => "Jamaica",
    "JP" => "Japan",
    "JO" => "Jordan",
    "KZ" => "Kazakhstan",
    "KE" => "Kenya",
    "KW" => "Kuwait",
    "LB" => "Lebanon",
    "LY" => "Libya",
    "LU" => "Luxembourg",
    "MY" => "Malaysia",
    "MX" => "Mexico",
    "MA" => "Morocco",
    "NL" => "Netherlands",
    "NZ" => "New Zealand",
    "NG" => "Nigeria",
    "NO" => "Norway",
    "OM" => "Oman",
    "PK" => "Pakistan",
    "PA" => "Panama",
    "PY" => "Paraguay",
    "PE" => "Peru",
    "PH" => "Philippines",
    "PL" => "Poland",
    "PT" => "Portugal",
    "QA" => "Qatar",
    "RO" => "Romania",
    "RU" => "Russian Federation",
    "SA" => "Saudi Arabia",
    "SN" => "Senegal",
    "SG" => "Singapore",
    "SK" => "Slovakia",
    "ZA" => "South Africa",
    "KR" => "South Korea",
    "ES" => "Spain",
    "LK" => "Sri Lanka",
    "SE" => "Sweden",
    "CH" => "Switzerland",
    "TH" => "Thailand",
    "TN" => "Tunisia",
    "TR" => "Türkiye",
    "AE" => "United Arab Emirates",
    "GB" => "United Kingdom",
    "US" => "United States",
    "UY" => "Uruguay",
    "VE" => "Venezuela, Bolivarian Republic of",
    "VN" => "Viet Nam",
    "YE" => "Yemen",
    "ZM" => "Zambia",
    "ZW" => "Zimbabwe",
];

@endphp

        
    <select>
        <option value="Select Country" selected disabled></option>
    @foreach ($countryList as $key => $item)

        <option value="{{ $key }}">{{ $item }}</option>

    @endforeach
    </select>
</body>

</html>
