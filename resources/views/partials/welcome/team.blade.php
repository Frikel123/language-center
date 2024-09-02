<section id="team">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="section-title">
                    <h2>Teachers <small>Meet Professional Trainers</small></h2>
                </div>

                <div class="owl-carousel owl-theme owl-client">
                    @foreach ($professeurs as $professeur)
                        <x-prof-card :professeur="$professeur" />
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
