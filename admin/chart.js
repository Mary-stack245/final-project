document.addEventListener("DOMContentLoaded", async () => {
  const ctx = document.getElementById("revenueChart").getContext("2d");
  let chart;

  // === 🎨 Create gradient colors for visual appeal ===
  const gradientBookings = ctx.createLinearGradient(0, 0, 0, 400);
  gradientBookings.addColorStop(0, "rgba(79,70,229,0.4)");
  gradientBookings.addColorStop(1, "rgba(79,70,229,0)");

  const gradientRevenue = ctx.createLinearGradient(0, 0, 0, 400);
  gradientRevenue.addColorStop(0, "rgba(16,185,129,0.4)");
  gradientRevenue.addColorStop(1, "rgba(16,185,129,0)");

  // === 📡 Fetch data from the backend (fetch_revenue.php) ===
  async function fetchData() {
    try {
      const response = await fetch("fetch_revenue.php");
      if (!response.ok) throw new Error(`HTTP ${response.status}`);
      const data = await response.json();
      console.log("✅ Chart Data:", data);
      return data;
    } catch (err) {
      console.error("❌ Error fetching chart data:", err);
      return { labels: [], bookings: [], revenue: [] };
    }
  }

  // === 📊 Render (or update) the chart ===
  async function renderChart() {
    const result = await fetchData();

    if (chart) {
      // If chart already exists → update its data
      chart.data.labels = result.labels;
      chart.data.datasets[0].data = result.bookings;
      chart.data.datasets[1].data = result.revenue;
      chart.update();
      return;
    }

    // Otherwise create a new chart
    chart = new Chart(ctx, {
      type: "line",
      data: {
        labels: result.labels,
        datasets: [
          {
            label: "🚐 Bookings",
            data: result.bookings,
            borderColor: "#4f46e5",
            backgroundColor: gradientBookings,
            tension: 0.4,
            fill: true,
            borderWidth: 3,
            pointRadius: 5,
            pointBackgroundColor: "#4f46e5",
          },
          {
            label: "💵 Revenue (KES)",
            data: result.revenue,
            borderColor: "#10b981",
            backgroundColor: gradientRevenue,
            tension: 0.4,
            fill: true,
            borderWidth: 3,
            pointRadius: 5,
            pointBackgroundColor: "#10b981",
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          title: {
            display: true,
            text: "📅 Bookings & Revenue (Last 7 Days)",
            font: { size: 20, weight: "bold" },
            color: "#1f2937",
          },
          tooltip: {
            callbacks: {
              label: function (context) {
                const label = context.dataset.label || "";
                const value = context.parsed.y || 0;
                return label.includes("Revenue")
                  ? `${label}: KES ${value.toLocaleString()}`
                  : `${label}: ${value}`;
              },
            },
          },
          legend: {
            position: "top",
            labels: { color: "#1f2937", font: { size: 14 } },
          },
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: { color: "#1f2937" },
            title: { display: true, text: "Totals", color: "#1f2937" },
          },
          x: {
            ticks: { color: "#1f2937" },
            title: { display: true, text: "Date", color: "#1f2937" },
          },
        },
      },
    });
  }

  // Initial render + auto-refresh every 10s
  await renderChart();
  setInterval(renderChart, 10000);
});
