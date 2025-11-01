
<footer>
    <div class="footer-section">
        <div class="last-login">
            Utolsó belépés:
            <?php
                $loadUser = new Config();
                $lastlogin = $loadUser->lastLogin();
                echo $lastlogin['date'];
            ?>
        </div>
    </div>
    <div class="copyright">
        <?php
            echo date("Y");
        ?> @ Copyright, BLeslie
    </div>
    <?php
        if($url[2] != ''){
            if($url[2] != 'index.php'){    ?>
        <div id="timeFor" style="background: #e6d5bc; padding: 2px 4px 2px 4px; border: 2px dotted black;">
        </div>
        <?php 
                }
            } 
        ?>
</footer>


<script src="../library/assets/js/iziToast.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/ui/1.14.0/jquery-ui.js" integrity="sha256-u0L8aA6Ev3bY2HI4y0CAyr9H8FRWgX4hZ9+K7C2nzdc=" crossorigin="anonymous"></script>


<?php if(isset($_SESSION['success_message'])): ?>
    <script>

        iziToast.show({
            message: '<?php echo $_SESSION['success_message']; ?>',
            position: 'bottomRight',
            color: 'green'
        });
    </script>
<?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<?php if(isset($_SESSION['error_message'])): ?>
    <script>
        iziToast.show({
            message: '<?php echo $_SESSION['error_message']; ?>',
            position: 'bottomRight',
            color: 'red'
        });
    </script>
<?php unset($_SESSION['error_message']); ?>
<?php endif; ?>

<script>
        $(document).ready(function(){

            $("#nav-menu").click(function(){
                $(".dialog-menu").show()
            });

            $(".add-members").click(function(){
                $('.top-box-show').html('<div class="top-box align-vertical-middle profile-dialoge-show"><div class="profile-data"><div class="member-box-title">Tag felvitele</div><label for="name-input" class="name-label">Név:</label><input type="text" id="name-input"><label for="status-input" class="status-label">Státusz:</label><input type="text" id="status-input"><label for="class-input" class="class-label">Osztály:</label><input type="text" id="classes-input"><label for="email-input" class="email-label">E-mail:</label><input type="text" id="email-input"><button type="submit" id="profile-upload">Hozzáad</button></div>')
            });

            $(".add-books").click(function(){
                $('.top-box-show-add').html('<div class="top-box align-vertical-middle profile-dialoge-show"><div class="book-data"><div class="book-box-title">Könyv felvitele</div><label for="author-input" class="author-label">Szerzõ:</label><input type="text" id="author-input"><label for="book-title" class="title-label">Könyv címe:</label><input type="text" id="book-title"><label for="isbn-id" class="isbn-label">ISBN:</label><input type="text" id="isbn-id"><button type="submit" id="book-upload">Hozzáad</button></div>')
            });

            $(document).on('click', '#profile-upload', function() {
                var name = $('#name-input').val()
                var status = $('#status-input').val()
                var classinput = $('#classes-input').val()
                var email = $('#email-input').val()
            
                if(name!=''){
                    $.post('http://localhost/library/core/ajax/addMembers.php', {
                        name: name,
                        status: status,
                        classinput: classinput,
                        email: email
                    }, function(data) {
                        $('.top-box-show').hide();
                        location.reload()
                    })
                }

            })

            $(document).on('click', '#book-upload', function() {
                var author = $('#author-input').val()
                var title = $('#book-title').val()
                var isbn = $('#isbn-id').val()
                
                if(author!=''){
                    $.post('http://localhost/library/core/ajax/addBook.php', {
                        author: author,
                        title: title,
                        isbn: isbn
                    }, function(data) {
                        $('.top-box-show').hide();
                        location.reload()
                    })
                }

            })
        });

        $(document).on('click', '#user-update', function() {
            var userid = $(this).data('userid');
            var name = $(this).data('name');
            var status = $(this).data('status');
            var classid = $(this).data('class');
            var email = $(this).data('email');

            $('.top-box-show2').html('<div class="change-input-wrap"><div class="change-input"><div class="change-input-title"><h3>Adatok môdosítása</h3></div><label for="first-name-change">Név:</label><input type="text" name="" id="first-name-change" value="' + name + '" class="input-style"><label for="status-change">Státusz:</label><input type="text" name="" id="status-change" value="' + status + '" class="input-style"><label for="class-change">Osztály: </label><input type="text" name="" id="class-change" value="' + classid + '" class="input-style"><label for="email-change">E-mail:</label><input type="text" name="" id="email-change" value="' + email + '" class="input-style"><input type="hidden" id="hidden-id" value="' + userid + '"><button id="member-update-button">Módosít</button></div></div>');
            
        })

        $(document).on('click', '#member-update-button', function() {
                var userid = $('#hidden-id').val()
                var name = $('#first-name-change').val()
                var status = $('#status-change').val()
                var classinput = $('#class-change').val()
                var email = $('#email-change').val()

                console.log(userid,name,status,classinput,email);

                if(name!=''){
                    $.post('http://localhost/library/core/ajax/updateMembers.php', {
                        userid: userid,
                        name: name,
                        status: status,
                        classinput: classinput,
                        email: email
                    }, function(data) {
                        $('.top-box-show2').hide();
                        location.reload()
                    })
                }
                
            })

        $(document).on('click', '#book-update', function() {
            var bookid = $(this).data('bookid');
            var author = $(this).data('author');
            var title = $(this).data('title');
            var isbn = $(this).data('isbn');

            

            $('.top-box-show3').html('<div class="change-input-wrap"><div class="change-input"><div class="change-input-title"><h3>Adatok môdosítása</h3></div><label for="author-name-change">Szerzõ:</label><input type="text" name="" id="author-name-change" value="' + author + '" class="input-style"><label for="title-change">Cím:</label><input type="text" name="" id="title-change" value="' + title + '" class="input-style"><label for="isbn-change">ISBN: </label><input type="text" name="" id="isbn-change" value="' + isbn + '" class="input-style"><input type="hidden" id="hidden-id" value="' + bookid + '"><button id="book-update-button">Módosít</button></div></div>');
            
        })

        $(document).on('click', '#book-update-button', function() {
            var booksid = $('#hidden-id').val()
            var authors = $('#author-name-change').val()
            var titles = $('#title-change').val()
            var isbns = $('#isbn-change').val()
            
            if(authors!=''){
                $.post('http://localhost/library/core/ajax/updateBook.php', {
                    booksid: booksid,
                    authors: authors,
                    titles: titles,
                    isbns: isbns
                }, function(data) {
                    $('.top-box-show3').hide();
                    location.reload()
                    
                })
            }

        })

        $(document).on('click', '#user-update', function() {
            var getbookid = $(this).data('id');
            var name = $(this).data('name');
            var relation = $(this).data('relation');
            var status = $(this).data('status');
            var statusNeg = (status == "igen") ? "nem" : "igen";
            
            var classid = $(this).data('class');
            var email = $(this).data('email');
            var title = $(this).data('title');
            var isbn = $(this).data('isbn'); 
            
            // atnezni!!!!
            $('.top-box-show4').html('<div class="change-input-wrap"><div class="change-input"><div class="change-input-title"><h3>Részletes adatok</h3></div><label for="first-name-change">Név:</label><input type="text" name="" id="first-name-change" value="' + name + '" class="input-style" disabled><label for="status-change">Státusz:</label><input type="text" name="" id="relation-change" value="' + relation + '" class="input-style" disabled><label for="class-change">Osztály: </label><input type="text" name="" id="class-change" value="' + classid + '" class="input-style" disabled><label for="email-change">E-mail:</label><input type="text" name="" id="email-change" value="' + email + '" class="input-style" disabled><label for="title-change">Könyv címe:</label><input type="text" name="" id="title-change" value="' + title + '" class="input-style" disabled><label for="isbn-change">ISBN:</label><input type="text" name="" id="isbn-change" value="' + isbn + '" class="input-style" disabled><label for="isbn-change">Visszahozta?:</label><select name="rebook" id="rebook"><option value="' + status + '" selected>'+ status +'</option><option value="' + statusNeg + '">' + statusNeg + '</option></select><label for="time-change">Meghosszabítja?:</label><select name="time" id="time"><option value="0">igen</option><option value="1" selected>nem</option></select><input type="hidden" id="hidden-id" value="' + getbookid + '"><button id="getbook-update-button" style="cursor:pointer;">Módosít</button></div></div>');
            
        })

        $(document).on('click', '#getbook-update-button', function() {
            var getbookid = $('#hidden-id').val()
            var rebook = $('#rebook').val()
            var time = $('#time').val()

            if(rebook=='igen'){
                $.post('http://localhost/library/core/ajax/getBook.php', {
                    getbookid: getbookid,
                    rebook: rebook
                }, function(data) {
                    $('.top-box-show4').hide();
                    location.reload()
                })
            }

            if(time==0){
                $.post('http://localhost/library/core/ajax/getBook.php', {
                    getbookid: getbookid
                }, function(data) {
                    $('.top-box-show4').hide();
                    location.reload()
                })
            }

            
            
        })

        $(document).on('click', '.exit', function() {
            $('.change-input-wrap').hide()
            
        })

        $(document).on('click', '.add-books', function() {
            $('.top-getbox-show').slideToggle('slow')
            
        })

        $(document).on('click', '#question', function() {
            $('.top-question-show').toggle();
            
        })

        $(document).on('click', '#list-book', function() {
            var id = $(this).data('userid');
            $(this).children('#list-book>div').toggle();
        })

        $(document).on('click', '#add-getbook', function() {
            var userid = $('#member-opt-value').val()
            var bookid = $('#book-opt-value').val()

            $.post('http://localhost/library/core/ajax/getBook.php', {
                userid: userid,
                bookid: bookid
            }, function(data) {
                $('.top-getbox-show').hide();
                location.reload()
            })
            
        })

        $(document).on('keyup', 'input#search-member', function() {
        var searchText = $(this).val().trim();
        
        if (searchText == '') {
            $('.search-result').empty();
        } else {
            $.post('http://localhost/library/core/ajax/search.php', {
                searchText: searchText
            }, function(data) {
                if (data == '') {
                    $('.search-result').html('<p>No user found</p>')
                } else {
                    $('.search-result').html(data);
                }
            })
        }
    })

        $(document).mouseup(function(e) {
                var container = new Array();
                container.push($('.dialog-menu'));
                container.push($('.top-box'));
                container.push($('.change-input-wrap'));

                $.each(container, function(key, value) {
                    if (!$(value).is(e.target) && $(value).has(e.target).length === 0) {
                        $(value).hide();
                    }
                })

            })

            
    </script>

    <script>
        document.getElementById("timeFor").innerHTML = "Idõkeret: 60 m";
        // Set the date we're counting down to
        var countDownDate = new Date().getTime() + 60*60*1000

        // Update the count down every 1 second
        var x = setInterval(function() {
        var now = new Date().getTime();

        // Get today's date and time
            
        // Find the distance between now and the count down date
        var distance = countDownDate - now;
            
        // Time calculations for days, hours, minutes and seconds
        
        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);
            
        // Output the result in an element with id="demo"
        document.getElementById("timeFor").innerHTML = "Idõkeret: " + minutes + "m " + seconds + "s ";
            
        // If the count down is over, write some text 
        if (distance < 0) {
            clearInterval(x);
            var y = setInterval(() => {
                document.getElementById("timeFor").innerHTML = "Idõkeret lejárt";
                clearInterval(y);
            }, 1500);
            location.href = "index.php";
        }
        }, 1000);
    </script>

</body>
</html>