<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>
hello, {{$name ?? "Guest"}}
</h1>

@if($name == "")
<h3>{{"Name is empty"}}</h3>
 @elseif($name == "jigar")
 <h3>{{"Name is jigar"}}</h3>
 @else 
 {{"Name is incorrect"}}
@endif()


<!-- 
@for ($i=1; $i<=10; $i++)
     {{$i}}
@endfor -->

@php 
$country_list = array(
		"Afghanistan",
		"Albania",
		"Algeria",
		"Andorra",
		"Angola",
		"Israel",
		"Italy",
		"Jamaica",
		"Japan",
		"Jordan",
		"Kazakhstan",
		"Kenya",
		"Kiribati",
		"Korea, North",
		"Korea, South",
		"Kuwait",
		"Kyrgyzstan",
		"Laos",
		"Swaziland",
		"Sweden",
		"Switzerland",
		"Syria",
		"Taiwan",
		"Tajikistan",
		"Tanzania",
		"Thailand",
		"Togo",
		"Tonga",
		"Trinidad and Tobago",
		"Tunisia",
		"Turkey",
		"Turkmenistan",
		"Tuvalu",
		"Uganda",
		"Ukraine",
		"United Arab Emirates",
		"United Kingdom",
		"United States",
		"Uruguay",
		"Uzbekistan",
		"Vanuatu",
		"Vatican City",
		"Venezuela",
		"Vietnam",
		"Yemen",
		"Zambia",
		"Zimbabwe"
	);
@endphp
<select>
@foreach($country_list as $key=> $i)
    <option value="{{$key}}">{{$i}}</option>
@endforeach
</select>

<!-- @for ($i=1; $i<=10; $i++)
@if($i == 5)
    @break
@endif
{{$i}}

@endfor -->
</body>
</html>