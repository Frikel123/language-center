<section id="contact">
    <div class="container">
        <div class="row">

            <div class="col-md-6 col-sm-12">
                <form action="{{ route('contact.store') }}" method="POST" id="contact-form" role="form">
                    @csrf                    
                    <div class="section-title">
                        <h2>Contact us <small>we love conversations. let us talk!</small></h2>
                    </div>

                    <div class="col-md-12 col-sm-12">
                        <input type="text" class="form-control" placeholder="Enter full name" name="name"
                            required="">

                        <input type="email" class="form-control" placeholder="Enter email address" name="email"
                            required="">

                        <textarea class="form-control" rows="6" placeholder="Tell us about your message" name="messages" required=""></textarea>
                    </div>

                    <div class="col-md-4 col-sm-12">
                        <input type="submit" class="form-control" name="send message" value="Send Message">
                    </div>

                </form>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="google-map">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2613.2579783006727!2d-5.000299726553552!3d34.03372205941753!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd9f8b40e568e5eb%3A0x1d2cf2c78fbb98b2!2s5%20Av.%20Mohammed%20Zerktouni%2C%20F%C3%A8s%2030050!5e1!3m2!1sen!2sma!4v1724939813605!5m2!1sen!2sma"
                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>

                </div>
            </div>

        </div>
    </div>
</section>
