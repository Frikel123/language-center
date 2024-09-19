<div class="col-md-4 col-sm-12">
    <div class="footer-info newsletter-form">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible"
                style="color:white !important;background-color:rgb(43, 173, 54);font-weight:bold;">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <strong>{{ session('success') }}</strong>
            </div>
        @endif
        <div class="section-title">
            <h2>Newsletter Signup</h2>
        </div>
        <div>
            <div class="form-group">
                <form wire:submit="store">
                    @csrf
                    <input type="email" class="form-control" placeholder="Enter your email" wire:model="email"
                        id="email">
                    @error('email')
                        <span style="margin: 0;color:red;font-size:12px;display:block;">{{ $message }}</span>
                    @enderror
                    <input type="submit" class="form-control" name="submit" id="form-submit" value="Send me">
                </form>
                <span><sup>*</sup> Please note - we do not spam your email.</span>
            </div>
        </div>
    </div>
</div>
