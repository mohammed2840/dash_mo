<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Responsive Admin &amp; Dashboard Template based on Bootstrap 5">
	<meta name="author" content="AdminKit">
	<meta name="keywords" content="adminkit, bootstrap, bootstrap 5, admin, dashboard, template, responsive, css, sass, html, theme, front-end, ui kit, web">

	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="shortcut icon" href="{{ asset('img/icons/icon-48x48.png') }}" />

	<title>@yield('title')</title>

	<link href="{{ asset('css/app2.css') }}" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

	{{-- لو عندك ستايل RTL خاص افتحه هنا --}}
	{{-- <link href="{{ asset('css/custom.css') }}" rel="stylesheet"> --}}
</head>
<body>
    @includeIf('components.header')
    <div class="wrapper">
        @includeIf('components.sidebar')
        <div class="main">
			@includeIf('components.navbar')

            {{-- هنا يندمج محتوى كل صفحة --}}
            @yield('content')

            @includeIf('components.footer')
        </div>
    </div>

	<script src="{{ asset('js/app.js') }}"></script>

	{{-- سكربتات الشارت والماب كما عندك --}}
	<script>
		document.addEventListener("DOMContentLoaded", function() {
			var ctx = document.getElementById("chartjs-dashboard-line")?.getContext("2d");
			if (!ctx) return;
			var gradient = ctx.createLinearGradient(0, 0, 0, 225);
			gradient.addColorStop(0, "rgba(215, 227, 244, 1)");
			gradient.addColorStop(1, "rgba(215, 227, 244, 0)");
			new Chart(document.getElementById("chartjs-dashboard-line"), {
				type: "line",
				data: {
					labels: ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],
					datasets: [{
						label: "Sales ($)",
						fill: true,
						backgroundColor: gradient,
						borderColor: window.theme?.primary || "#3b82f6",
						data: [2115,1562,1584,1892,1587,1923,2566,2448,2805,3438,2917,3327]
					}]
				},
				options: { maintainAspectRatio:false }
			});
		});
	</script>

	<script>
		document.addEventListener("DOMContentLoaded", function() {
			if (!document.getElementById("chartjs-dashboard-pie")) return;
			new Chart(document.getElementById("chartjs-dashboard-pie"), {
				type: "pie",
				data: {
					labels: ["Chrome","Firefox","IE"],
					datasets: [{
						data: [4306,3801,1689],
						backgroundColor: [window.theme?.primary, window.theme?.warning, window.theme?.danger],
						borderWidth: 5
					}]
				},
				options: { responsive:true, maintainAspectRatio:false, cutoutPercentage:75 }
			});
		});
	</script>

	<script>
		document.addEventListener("DOMContentLoaded", function() {
			if (!document.getElementById("chartjs-dashboard-bar")) return;
			new Chart(document.getElementById("chartjs-dashboard-bar"), {
				type: "bar",
				data: {
					labels: ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],
					datasets: [{
						label: "This year",
						backgroundColor: window.theme?.primary,
						borderColor: window.theme?.primary,
						hoverBackgroundColor: window.theme?.primary,
						hoverBorderColor: window.theme?.primary,
						data: [54,67,41,55,62,45,55,73,60,76,48,79],
						barPercentage:.75, categoryPercentage:.5
					}]
				},
				options: { maintainAspectRatio:false }
			});
		});
	</script>

	<script>
		document.addEventListener("DOMContentLoaded", function() {
			const markers = [
				{coords:[31.230391,121.473701],name:"Shanghai"},
				{coords:[28.704060,77.102493], name:"Delhi"},
				{coords:[6.524379, 3.379206],  name:"Lagos"},
				{coords:[35.689487,139.691711],name:"Tokyo"},
				{coords:[23.129110,113.264381],name:"Guangzhou"},
				{coords:[40.7127837,-74.0059413],name:"New York"},
				{coords:[34.052235,-118.243683],name:"Los Angeles"},
				{coords:[41.878113,-87.629799], name:"Chicago"},
				{coords:[51.507351,-0.127758],  name:"London"},
				{coords:[40.416775,-3.703790],  name:"Madrid"}
			];
			if (window.jsVectorMap && document.getElementById("world_map")) {
				const map = new jsVectorMap({
					map: "world",
					selector: "#world_map",
					zoomButtons: true,
					markers: markers,
					markerStyle: {
						initial: { r:9, strokeWidth:7, stokeOpacity:.4, fill: window.theme?.primary },
						hover:   { fill: window.theme?.primary, stroke: window.theme?.primary }
					}
				});
				window.addEventListener("resize", () => map.updateSize());
			}
		});
	</script>

	<script>
		document.addEventListener("DOMContentLoaded", function() {
			const el = document.getElementById("datetimepicker-dashboard");
			if (el && window.flatpickr) {
				el.flatpickr({
					inline: true,
					prevArrow: "<span title=\"Previous month\">&laquo;</span>",
					nextArrow: "<span title=\"Next month\">&raquo;</span>",
				});
			}
		});
	</script>
</body>
</html>
