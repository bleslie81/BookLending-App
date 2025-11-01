<?php
    if(!isset($_COOKIE['logset'])) {
        header("Location:index.php"); 
    }
    $url = parse_url($_SERVER['REQUEST_URI']);
    $url = explode('/', $url['path']); 
?>
<?php
    include "core/config.php";
    include "core/model.php";
    include "includes/header.php";

    $loadBooks = new Config();
?>

<section class="books">
    
    <div class="add-books">
        <span><i class="fa-solid fa-plus"></i></span>
        <span>Könyv felvitele</span>
    </div>

    <div class="top-box-show-add"></div>

    <div class="members-row">
        <table id="members">
        <tr>
            <th>Szerzõ</th>
            <th>Cím</th>
            <th>ISBN</th>
            <th>Módosítás</th>
        </tr>
        <?php
            $books = $loadBooks->fetchBooks();
            foreach($books as $book){
        ?>
        <tr>
            <td><?php echo $book['author']; ?></td>
            <td><?php echo $book['title']; ?></td>
            <td><?php echo $book['isbn']; ?></td>
            <td>
                <div id="book-update" data-bookid="<?php echo $book['id']; ?>" data-author="<?php echo $book['author']; ?>" data-title="<?php echo $book['title']; ?>" data-isbn="<?php echo $book['isbn']; ?>">
                    <span><i class="fa-solid fa-pen-to-square" style="font-size:1.5rem; cursor:pointer;"></i></span>
                </div>
                
            </td>
        </tr>
        <tr>
            <td style="border:none !important;">
                <div id="list-book" data-userid="<?php echo $book['id']; ?>">
                
                    <span><i class="fa-solid fa-plus" style="font-size:1rem; cursor:pointer;" id="list-details"></i></span>
                    <span style="font-size:.9rem; cursor:pointer;"><i>Elõzmény</i></span>
                
                    <div class="top-getbox-show" style="box-shadow: 1px 1px 1px gray;">
                        
                        <?php
                            $id=$book['id'];
                            $prevmembers = $loadBooks->whichMemberGetBooks($id);
                            if($prevmembers){
                        ?>
                        <div style="display: flex; flex-direction: row; background: beige;">
                            <span style="flex-basis: 50%; padding: 2px;">Név</span>
                            <span style="padding: 2px;">E-mail</span>
                        </div>
                        <?php
                            foreach($prevmembers as $prevmember){
                        ?>
                        <div style="display: flex; flex-direction: row; border-bottom: 1px dotted;">
                            <div style="flex-basis: 50%; padding: 2px;"><?php echo $prevmember['name']; ?></div>
                            <div style="padding: 2px;"><?php echo $prevmember['email']; ?></div>
                        </div>
                        <?php
                            }
                            }else{
                                echo 'Még nem kölcsönözte ki senki!';
                            }
                        ?>
                    </div>
                </div>
            </td>
            

        </tr>
        <?php  
            }
        ?>
        </table>
    </div>
    <div class="stat">
        <p style="font-style: italic;">Jelenleg <span><?php $bookscount = $loadBooks->countBooks(); echo($bookscount['COUNT(*)']); ?></span> könyv van az adatbázisban.</p>
    </div>
    <div class="top-box-show3"></div>
</section>

<?php
    include "includes/footer.php";
?>