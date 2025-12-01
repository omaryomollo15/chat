@section('header', 'Chatbot')
@extends('main.side_menu')
@section('admin_content')
    <!DOCTYPE html>
    <html lang="sw" dir="ltr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ env('# APP_NAME') }}</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
            integrity="sha512-Fo3rlrZj/k7ujTnHg4CGR2D7kSs0v4LLanw2qksYuRlEzO+tcaEPQogQ0KaoGN26/zrn20ImR1DfuLWnOo7aBA=="
            crossorigin="anonymous">
        <link
            href="https://fonts.googleapis.com/css2?family=SF+Pro+Display:wght@400;500;600&family=Inter:wght@400;500;600&family=Roboto:wght@400;500&display=swap"
            rel="stylesheet">
        <link
            href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Roboto:wght@400;500&display=swap"
            rel="stylesheet">
        @include('chatbot.styles')
    </head>
    <script>
        $(document).ready(function() {
            $('.container-fluid > div').removeAttr('style');
        });

        $(document).ready(function() {
            function toggleChatbotDocs() {
                if ($(window).width() <= 1200) {
                    $('#chat-app').hide();
                } else {
                    $('#chat-app').show();
                }
            }
            toggleChatbotDocs(); // Initial check

            $(window).resize(function() {
                toggleChatbotDocs(); // Re-check on window resize
            });
        });
    </script>
   @livewire('chatbot.chat-bot')
    @include('chatbot.data')
    @include('chatbot.script')

    </html>
@endsection
