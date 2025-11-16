(function ($) {
	"use strict"; // Start of use strict

	// Toggle the side navigation
	$("#sidebarToggle, #sidebarToggleTop").on("click", function (e) {
		$("body").toggleClass("sidebar-toggled");
		$(".sidebar").toggleClass("toggled");
		if ($(".sidebar").hasClass("toggled")) {
			$(".sidebar .collapse").collapse("hide");
		}
	});

	// Close any open menu accordions when window is resized below 768px
	$(window).resize(function () {
		if ($(window).width() < 768) {
			$(".sidebar .collapse").collapse("hide");
		}

		// Toggle the side navigation when window is resized below 480px
		if ($(window).width() < 480 && !$(".sidebar").hasClass("toggled")) {
			$("body").addClass("sidebar-toggled");
			$(".sidebar").addClass("toggled");
			$(".sidebar .collapse").collapse("hide");
		}
	});

	// Prevent the content wrapper from scrolling when the fixed side navigation hovered over
	$("body.fixed-nav .sidebar").on(
		"mousewheel DOMMouseScroll wheel",
		function (e) {
			if ($(window).width() > 768) {
				var e0 = e.originalEvent,
					delta = e0.wheelDelta || -e0.detail;
				this.scrollTop += (delta < 0 ? 1 : -1) * 30;
				e.preventDefault();
			}
		}
	);

	// Scroll to top button appear
	$(document).on("scroll", function () {
		var scrollDistance = $(this).scrollTop();
		if (scrollDistance > 100) {
			$(".scroll-to-top").fadeIn();
		} else {
			$(".scroll-to-top").fadeOut();
		}
	});

	// Smooth scrolling using jQuery easing
	$(document).on("click", "a.scroll-to-top", function (e) {
		var $anchor = $(this);
		$("html, body")
			.stop()
			.animate(
				{
					scrollTop: $($anchor.attr("href")).offset().top,
				},
				1000,
				"easeInOutExpo"
			);
		e.preventDefault();
	});
})(jQuery); // End of use strict

// Dashboard Charts JavaScript
document.addEventListener("DOMContentLoaded", function () {
	console.log("Dashboard charts initialized");

	// Data dari PHP - di-pass melalui global variable
	if (typeof dashboardData !== "undefined") {
		initializeCharts(dashboardData);
	} else {
		console.error("Dashboard data not found");
	}
});

function initializeCharts(data) {
	console.log("Initializing charts with data:", data);

	const chartData = data.chart_data;
	const totalPembayaran = data.total_pembayaran_bulan_ini;
	const totalPengeluaran = data.total_pengeluaran_bulan_ini;

	// Fungsi untuk memformat angka sebagai Rupiah
	function formatRupiah(angka) {
		if (!angka) angka = 0;
		return (
			"Rp " +
			Math.round(angka)
				.toString()
				.replace(/\B(?=(\d{3})+(?!\d))/g, ".")
		);
	}

	// 1. Line Chart - Saldo 12 Bulan
	const saldoCtx = document.getElementById("saldoChart");
	if (saldoCtx) {
		try {
			new Chart(saldoCtx, {
				type: "line",
				data: {
					labels: chartData.labels,
					datasets: [
						{
							label: "Saldo",
							data: chartData.saldo,
							borderColor: "#4e73df",
							backgroundColor: "rgba(78, 115, 223, 0.1)",
							fill: true,
							tension: 0.4,
							borderWidth: 2,
						},
					],
				},
				options: {
					responsive: true,
					maintainAspectRatio: false,
					plugins: {
						legend: {
							position: "top",
						},
						tooltip: {
							callbacks: {
								label: function (context) {
									return (
										context.dataset.label + ": " + formatRupiah(context.raw)
									);
								},
							},
						},
					},
					scales: {
						y: {
							beginAtZero: true,
							ticks: {
								callback: function (value) {
									return formatRupiah(value);
								},
							},
						},
					},
				},
			});
			console.log("Saldo chart initialized");
		} catch (error) {
			console.error("Error initializing saldo chart:", error);
		}
	}

	// 2. Pie Chart - Rasio Pembayaran vs Pengeluaran
	const pieCtx = document.getElementById("rasioPieChart");
	if (pieCtx) {
		try {
			// Jika kedua nilai 0, beri nilai default kecil untuk menghindari error
			const piePembayaran =
				totalPembayaran > 0 ? totalPembayaran : totalPengeluaran > 0 ? 0 : 1;
			const piePengeluaran =
				totalPengeluaran > 0 ? totalPengeluaran : totalPembayaran > 0 ? 0 : 1;

			new Chart(pieCtx, {
				type: "doughnut",
				data: {
					labels: ["Pembayaran", "Pengeluaran"],
					datasets: [
						{
							data: [piePembayaran, piePengeluaran],
							backgroundColor: ["#1cc88a", "#e74a3b"],
							hoverBackgroundColor: ["#17a673", "#d52a1a"],
							hoverBorderColor: "rgba(234, 236, 244, 1)",
						},
					],
				},
				options: {
					responsive: true,
					maintainAspectRatio: false,
					plugins: {
						legend: {
							display: false,
						},
						tooltip: {
							callbacks: {
								label: function (context) {
									const label = context.label || "";
									const value = context.raw || 0;
									const total = context.dataset.data.reduce((a, b) => a + b, 0);
									const percentage =
										total > 0 ? Math.round((value / total) * 100) : 0;
									return (
										label +
										": " +
										formatRupiah(value) +
										" (" +
										percentage +
										"%)"
									);
								},
							},
						},
					},
					cutout: "70%",
				},
			});
			console.log("Pie chart initialized");
		} catch (error) {
			console.error("Error initializing pie chart:", error);
		}
	}

	// 3. Bar Chart - Perbandingan
	const comparisonCtx = document.getElementById("comparisonChart");
	if (comparisonCtx) {
		try {
			new Chart(comparisonCtx, {
				type: "bar",
				data: {
					labels: chartData.labels,
					datasets: [
						{
							label: "Pembayaran",
							data: chartData.pembayaran,
							backgroundColor: "#1cc88a",
							borderColor: "#1cc88a",
							borderWidth: 1,
						},
						{
							label: "Pengeluaran",
							data: chartData.pengeluaran,
							backgroundColor: "#e74a3b",
							borderColor: "#e74a3b",
							borderWidth: 1,
						},
					],
				},
				options: {
					responsive: true,
					maintainAspectRatio: false,
					plugins: {
						legend: {
							position: "top",
						},
						tooltip: {
							callbacks: {
								label: function (context) {
									return (
										context.dataset.label + ": " + formatRupiah(context.raw)
									);
								},
							},
						},
					},
					scales: {
						y: {
							beginAtZero: true,
							ticks: {
								callback: function (value) {
									return formatRupiah(value);
								},
							},
						},
					},
				},
			});
			console.log("Comparison chart initialized");
		} catch (error) {
			console.error("Error initializing comparison chart:", error);
		}
	}
}
