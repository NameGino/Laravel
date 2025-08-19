@if ($tag === "p")
    <p {{ $attributes->merge(["class" => "m-4 text-sm " . $class]) }} role="alert" style="border-radius: 0.5rem;">
        <span class="font-medium"> {{$title ?? "Info alert: "}} </span> {{$slot}}
    </p>
@else
  <div {{ $attributes->merge (["class" => "m-4 text-sm " . $class])}} role="alert" style="border-radius: 0.5rem;">
    <span class="font-medium"> {{$title ?? "Info alert: "}} </span> {{$slot}}
  </div>
@endif
