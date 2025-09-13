<div class="container">
    <div class="row mt-4">
        <div class="col">
            <nav class="nav" aria-label="Airline alphabet pagination">
                <ul class="pagination d-flex flex-wrap justify-content-center gap-1 rounded">
                    <li class="page-item border border-dark border-opacity-25 rounded m-0 {{ empty($letter) ? 'active' : '' }}">
                        <a class="page-link" href="/admin/airlines/filter/all">All</a>
                    </li>
                    @foreach (range('A', 'Z') as $char)
                        <li class="page-item border border-dark border-opacity-25 rounded m-0 {{ isset($letter) && $letter == $char ? 'active' : '' }}">
                            <a class="page-link"
                                href="{{ url('/admin/airlines/filter/' . $char) }}">{{ $char }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>
            <div id="airline-list" class="ps-3">
                @php
                    $letter = $letter ?? null;
                @endphp
                @include('pages.apps.airlines.partials.airline.airline_list', [
                    'airlines' => $airlines,
                    'letter' => $letter,
                ])
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".page-link").forEach(link => {
                link.addEventListener("click", function(e) {
                    e.preventDefault();

                    let url = this.getAttribute("href");

                    fetch(url, {
                            headers: {
                                "X-Requested-With": "XMLHttpRequest"
                            }
                        })
                        .then(res => res.text())
                        .then(html => {
                            document.getElementById("airline-list").innerHTML = html;
                            document.querySelectorAll(".page-item").forEach(li => li.classList
                                .remove("active"));
                            this.closest(".page-item").classList.add("active");
                        })
                        .catch(err => console.error("Error loading airlines:", err));
                });
            });
        });
    </script>
@endpush
