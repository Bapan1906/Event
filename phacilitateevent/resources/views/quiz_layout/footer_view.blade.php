    <footer id="footer">
        <div class="container footer">
            <div class="mail-icon">
                <i class="fa-solid fa-envelope-open-text"></i>
            </div>
            <div class="footer-text">
                <p>Join our mailing list to stay up to date on all things Expotin</p>
                <form action="" class="footer-form">
                    <input type="text" placeholder="E-mail">
                    <button type="submit" class="footer-btn">Submit</button>
                </form>
            </div>
            <div class="footer-icon">
                <i class="fa-brands fa-facebook-f f-icon"></i>
                <i class="fa-brands fa-twitter f-icon"></i>
                <i class="fa-brands fa-instagram f-icon"></i>
                <i class="fa-brands fa-youtube f-icon"></i>
            </div>
            <div class="copyright">
                <p>@2025 Copyright. All Rights Reserved</p>
            </div>
        </div>
    </footer>

    <div class="quiz">
        <div class="quiz-box">
            @auth
                @if(isset($eventCode))
                    <a href="{{ route('quiz.dashbiard.list', ['event_code' => $eventCode]) }}">Quiz</a>
                @else
                    <a href="{{route('customer.login')}}">Quiz</a>
                @endif
            @else
                <a href="{{ route('customer.login') }}"> Quiz</a>
            @endauth

        </div>
    </div>


    <script src="{{ asset('assets/js/jquery-3.4.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>
