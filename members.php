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

    $loadMembers = new Config();
?>

<section class="search-member">
    <div class="input-search">
        <label for="search-member">Tag keresése:</label>
        <input type="search" name="search-member" id="search-member">
    </div>
    <div class="search-result" style="position: relative;left: 103px;top: -9px; width: fit-content;">

    </div>
</section>

<section class="members">
    <div class="add-members">
        <span><i class="fa-solid fa-plus"></i></span>
        <span>Tag felvitele</span>
    </div>

    <div class="top-box-show"></div>

    <div class="members-row">
        <table id="members">
        <tr>
            <th>Név</th>
            <th>Státusz</th>
            <th>Osztály</th>
            <th>E-mail</th>
            <th>Módosítás</th>
            <th>Részletek</th>
        </tr>
        <?php
            $members = $loadMembers->fetchMembers();
            foreach($members as $member){
        ?>
        <tr>
            <td><?php echo $member['name']; ?></td>
            <td><?php echo $member['relation']; ?></td>
            <td><?php echo $member['class']; ?></td>
            <td><?php echo $member['email']; ?></td>
            <td>
                <div id="user-update" data-userid="<?php echo $member['id']; ?>" data-name="<?php echo $member['name']; ?>" data-status="<?php echo $member['relation']; ?>" data-class="<?php echo $member['class']; ?>" data-email="<?php echo $member['email']; ?>">
                    <span><i class="fa-solid fa-pen-to-square" style="font-size:1.5rem; cursor:pointer; padding-right: 9px;"></i></span>
                   
                </div>
                
            </td>
            <td>
                <div id="user-details">
                    <a href="member.php?id=<?php echo $member['id']; ?>" class="align-middle" style="color:black; display: flex;">
                        <span><i class="fa-solid fa-magnifying-glass" style="font-size:1.5rem; cursor:pointer; padding-right: 9px;"></i></span>
                    </a>
                </div>
                
            </td>
        </tr>
        <tr>
            <td style="border:none !important;">
                <div id="list-book" data-userid="<?php echo $member['id']; ?>">
                    <span><i class="fa-solid fa-plus" style="font-size:1rem; cursor:pointer;" id="list-details"></i></span>
                    <span style="font-size:.9rem; cursor:pointer;"><i>Elõzmény</i></span>

                    <div class="top-getbox-show" style="box-shadow: 1px 1px 1px gray;">
                        
                        <?php
                            $id=$member['id'];
                            $prevbooks = $loadMembers->whichGetBooks($id);
                            if($prevbooks){
                        ?>
                        <div style="display: flex; flex-direction: row; background: beige;">
                            <span style="flex-basis: 50%; padding: 2px;">Cím</span>
                            <span style="padding: 2px;">ISBN</span>
                        </div>
                        <?php
                            foreach($prevbooks as $prevbook){
                        ?>
                        <div style="display: flex; flex-direction: row; border-bottom: 1px dotted;">
                            <div style="flex-basis: 50%; padding: 2px;"><?php echo $prevbook['title']; ?></div>
                            <div style="padding: 2px;"><?php echo $prevbook['isbn']; ?></div>
                        </div>
                        <?php
                            }
                            }else{
                                echo 'Még nem kõlcsõnzõtt ki semmit!';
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
        <p style="font-style: italic;">Jelenleg <span><?php $memberscount = $loadMembers->countMembers(); echo($memberscount['COUNT(*)']); ?></span> tag van az adatbázisban.</p>
    </div>
    <div class="top-box-show2"></div>
    
</section>

<?php
    include "includes/footer.php";
?>