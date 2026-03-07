<h3>Emotional Recovery Analytics 📊</h3>

<p>Total Healing Sessions: {{ $total }}</p>
<p>Successful Recoveries: {{ $recovered }}</p>
<p>Recovery Rate: {{ $percentage }}%</p>

<div class="progress">
  <div class="progress-bar bg-success"
    style="width: {{ $percentage }}%">
    {{ $percentage }}%
  </div>
</div>
