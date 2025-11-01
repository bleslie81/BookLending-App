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

    $loadgetBooks = new Config();
?>

<section class="getbooks">
    <div class="add-books">
        <span><i class="fa-solid fa-plus"></i></span>
        <span>Kölcsönzés</span>
    </div>
    <div class="top-getbox-show" style="margin-bottom: 15px;">
        <div class="getbook-option">
            <div class="member-opt">
                <label>Tag kiválasztása</label>
                <select name="member" id="member-opt-value" style="padding: 5px;">
                    <?php
                        $members = $loadgetBooks->fetchMembers();
                        foreach($members as $member){
                    ?>
                        <option value="<?php echo $member['id']; ?>"><?php echo $member['name']; ?>&nbsp;-&nbsp;<?php echo $member['email']; ?></option>
                    <?php
                        }
                    ?>
                </select>
            </div>
            <div class="book-opt">
                <label>Kõnyv kiválasztása</label>
                <select name="book" id="book-opt-value" style="padding: 5px;">
                <?php
                        $books = $loadgetBooks->fetchBooks();
                        foreach($books as $book){
                    ?>
                        <option value="<?php echo $book['id']; ?>"><?php echo $book['title']; ?>&nbsp;-&nbsp;<?php echo $book['isbn']; ?></option>
                    <?php
                        }
                    ?>
                </select>
            </div>
        </div>
        <div class="add-books" id="add-getbook">
            Kölcsönzés indítása
        </div>
    </div>



    <div class="members-row">
        <table id="members">
        <?php
            $getbooks = $loadgetBooks->fetchgetBooks();

            if($getbooks!=null){
        ?>
        <tr>
            <th>Kikölcsönzõ neve</th>
            <th>Könyv címe</th>
            <th>Kölcsönzés ideje</th>
            <th>Visszahozta?</th>
            <th>Módosít</th>
        </tr>
        <?php
            foreach($getbooks as $getbook){
            
        ?>
        <tr>
            <td><?php echo $getbook['name']; ?></td>
            <td><?php echo $getbook['title']; ?></td>
            <td><?php echo $getbook['date']; ?></td>
            <td style=<?php if($getbook['status']=='igen'){echo 'color:green;';}else{echo 'color:red;';} ?>><?php if($getbook['status']=='igen'){echo 'Igen';}else{echo 'Nem';} ?></td>
            <td>
                <!-- itt modositani kell!!!! -->
                <div id="user-update" data-id="<?php echo $getbook['id']; ?>" data-name="<?php echo $getbook['name']; ?>" data-status="<?php echo $getbook['status']; ?>" data-class="<?php echo $getbook['class']; ?>" data-email="<?php echo $getbook['email']; ?>" data-title="<?php echo $getbook['title']; ?>" data-isbn="<?php echo $getbook['isbn']; ?>" data-relation="<?php echo $getbook['relation']; ?>">
                    <span><i class="fa-solid fa-magnifying-glass" style="cursor:pointer;"></i></span>
                </div>
            </td>
        </tr>
        <?php  
                }
            }
        ?>
        </table>
    </div>
    <div class="stat">
        <p style="font-style: italic;">Jelenleg <span><?php $bookGetCount = $loadgetBooks->countGetBooks(); echo($bookGetCount['COUNT(*)']); ?></span> kõnyvet nem hoztak vissza.</p>
    </div>
    <div class="top-box-show4"></div>
</section>

<?php
    include "includes/footer.php";
?>