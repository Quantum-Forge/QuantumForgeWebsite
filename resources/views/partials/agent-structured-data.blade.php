@php
    $graph = \App\Support\AgentSite::structuredDataGraph(request());
@endphp
<script type="application/ld+json">{!! json_encode($graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>