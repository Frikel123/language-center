<footer id="footer">
    <div class="container">
        <div class="row">

            <div class="col-md-4 col-sm-6">
                <div class="footer-info">
                    <div class="section-title">
                        <h2>Address</h2>
                    </div>
                    <address>
                        <p>
                            Rue Mohammed 5 a cote des 4 coins,<br> Immeuble espace Fes 1er etage</p>
                    </address>

                    <ul class="social-icon">
                        <li><a href="https://www.facebook.com/share/dzFGPWrzao4qsnwT/?mibextid=qi2Omg"
                                class="fa fa-facebook-square" attr="facebook icon"></a></li>
                        <li><a href="https://wa.me/0639286523" class="fa fa-whatsapp"></a></li>
                        <li><a href="https://www.instagram.com/lightacademy_school/" class="fa fa-instagram"></a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="footer-info">
                    <div class="section-title">
                        <h2>Contact Info</h2>
                    </div>
                    <address>
                        <p>(+212) 639286523</p>
                        <p><a href="mailto:{{ env('APP_MAIL ') }}">{{ env('APP_MAIL') }}</a></p>
                    </address>


                </div>
            </div>

            @livewire('news-letter')

        </div>
    </div>
</footer>
