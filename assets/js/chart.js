document.addEventListener('DOMContentLoaded', function () {
  const dailyCtx = document.getElementById('dailyChart');
  const weeklyCtx = document.getElementById('weeklyChart');
  const monthlyCtx = document.getElementById('monthlyChart');

  let dailyChart, weeklyChart, monthlyChart;

  function loadCharts(office = '') {
    fetch('charts_data.php?office=' + encodeURIComponent(office))
      .then(res => res.json())
      .then(data => {
        // Totals
        document.getElementById('totalDaily').textContent = `Total: ${data.daily.total}`;
        document.getElementById('totalWeekly').textContent = `Total: ${data.weekly.total}`;
        document.getElementById('totalMonthly').textContent = `Total: ${data.monthly.total}`;

        // Daily Chart
        if (dailyChart) dailyChart.destroy();
        dailyChart = new Chart(dailyCtx, createChartConfig('Daily Feedback', data.daily.labels, data.daily.values));

        // Weekly Chart
        if (weeklyChart) weeklyChart.destroy();
        weeklyChart = new Chart(weeklyCtx, createChartConfig('Weekly Feedback', data.weekly.labels, data.weekly.values));

        // Monthly Chart
        if (monthlyChart) monthlyChart.destroy();
        monthlyChart = new Chart(monthlyCtx, createChartConfig('Monthly Feedback', data.monthly.labels, data.monthly.values));
      });
  }

  function createChartConfig(title, labels, values) {
    return {
      type: 'line',
      data: {
        labels: labels,
        datasets: [{
          label: title,
          data: values,
          borderColor: '#3b82f6',
          backgroundColor: 'rgba(59,130,246,0.2)',
          fill: true,
          tension: 0.4
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: { beginAtZero: true }
        }
      }
    };
  }

  // Load office list and bind filter
  fetch('get_offices.php')
    .then(res => res.json())
    .then(offices => {
      const select = document.getElementById('officeFilter');
      offices.forEach(office => {
        const opt = document.createElement('option');
        opt.value = office;
        opt.textContent = office;
        select.appendChild(opt);
      });
    });

  document.getElementById('officeFilter').addEventListener('change', function () {
    loadCharts(this.value);
  });

  loadCharts(); // initial
});
