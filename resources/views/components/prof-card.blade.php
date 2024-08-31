<div class="col-md-4 col-sm-4">
    <div class="item">
        <div class="team-thumb">
            <img src="{{ Storage::url($professeur->image) }}" class="img-responsive"
                alt="">
        </div>
        <div class="team-info">
            <h4>{{ $professeur->name }}</h4>
            <span>{{ $professeur->speciality ?? "I love teaching" }}</span>
        </div>
        <p>{{ $professeur->description }}</p>
        <ul class="social-icon">
            <li><a href="#" class="fa fa-facebook-square" attr="facebook icon"></a>
            </li>
            <li><a href="#" class="fa fa-twitter"></a></li>
            <li><a href="#" class="fa fa-instagram"></a></li>
        </ul>
    </div>
</div>