<?php
    class Config
    {
        private const DBHOST = 'localhost';
        private const DBUSER = 'root';
        private const DBPASS = '';
        private const DBNAME = 'library';

        private $dsn='mysql:host='.self::DBHOST.';dbname='.self::DBNAME.'';

        public $conn=null;

        public function __construct()
        {
            try {
                $this->conn=new PDO($this->dsn, self::DBUSER, self::DBPASS);
                $this->conn->exec("set names utf8mb4");
                $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                die('Error: '.$e->getMessage());
            }
            return $this->conn;
        }

        public function checkInput($variable)
        {
            $variable = htmlspecialchars($variable);
            $variable = trim($variable);
            $variable = stripslashes($variable);
            return $variable;
        }

        public function tokenSet($username){
            $tstrong = true;
            $token = bin2hex(openssl_random_pseudo_bytes(64, $tstrong));
            $date = date("Y-m-d");
            $sql = "UPDATE users SET token = ?, date= ? WHERE username = ?";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute([$token,$date,$username]);
            return $token;
        }

        public function lastLogin(){
            $sql = "SELECT date FROM users";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch();
            return $result;
        }

        public function fetchAdmin(){
            $sql = "SELECT * FROM users";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll();
            return $result;
        }

        public function fetchName(){
            $sql = "SELECT username FROM users";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll();
            return $result;
        }

        public function fetchDate(){
            $sql = "SELECT date FROM users";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll();
            return $result;
        }

        public function fetchMembers(){
            $sql = "SELECT * FROM members ORDER BY name ASC";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll();
            return $result;
        }

        public function fetchMembersById($id){
            $sql = "SELECT * FROM members WHERE id=?";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute([$id]);
            $result = $stmt->fetchAll();
            return $result;
        }

        public function fetchBooks(){
            $sql = "SELECT * FROM books ORDER BY title ASC";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll();
            return $result;
        }

        public function fetchgetBooks(){
            $sql = "SELECT g.id, m.name, b.title, b.author, b.isbn, g.date, g.status, m.email, m.class, m.relation FROM getbooks g LEFT JOIN members m ON g.userid=m.id LEFT JOIN books b ON g.bookid=b.id";
            // $sql = "SELECT * FROM getbooks as g, members as m, books as b WHERE g.userid=m.id AND g.bookid=b.id ";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll();
            return $result;
        }

        public function newsfetchProduct(){
            $afterDate = strtotime(date("Y-m-d"))-1209600; //jelenlegi időből kivonva a 2 hét óta eltelt mp száma
            $nowdate=date("Y-m-d");
            $afterdate = date("Y-m-d",$afterDate);
            $sql = "SELECT * FROM products WHERE date BETWEEN '$afterdate' AND '$nowdate' ORDER BY date DESC LIMIT 6";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute();
            
            return $stmt;
        }

        public function login($name,$psw){
            $sql = "SELECT * FROM users WHERE username='$name' AND password='$psw'";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll();
            
            return $result;
        }

        public function delete($id){
            $sql = "DELETE FROM new WHERE id=$id";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute();
            
            return $stmt;
        }

        public function deleteDoc($id){
            $sql = "DELETE FROM document WHERE id=$id";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute();
            
            return $stmt;
        }

        public function add($img,$name,$text,$date){

            $sql = "INSERT INTO new(id,img,address,text,date) VALUES (null,'$img','$name','$text','$date')";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute();

            return $stmt;
        }

        public function addMembers($name,$status,$class,$email){

            $sql = "INSERT INTO members(name,relation,class,email) VALUES ('$name','$status','$class','$email')";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute();

            return $stmt;
        }

        public function countMembers(){
            $sql = "SELECT COUNT(*) FROM members";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch();
            return $result;
        }

        public function countBooks(){
            $sql = "SELECT COUNT(*) FROM books";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch();
            return $result;
        }

        public function countGetBooks(){
            $sql = "SELECT COUNT(*) FROM `getbooks` WHERE `status`='nem'";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch();
            return $result;
        }

        public function updateMembers($userid,$name,$relation,$classinput,$email){

            $sql = "UPDATE members SET name=?, relation=? ,class=?, email=? WHERE id=?";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute([$name,$relation,$classinput,$email,$userid]);
            return $stmt;
        }

        public function whichGetBooks($id){
            $sql = "SELECT * FROM `getbooks`,`books` WHERE `userid` = ? AND `bookid` = books.id";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute([$id]);
            $result = $stmt->fetchAll();
            return $result;
        }

        public function whichGetBooksOut($id){
            $sql = "SELECT * FROM `getbooks`,`books` WHERE `userid` = ? AND `bookid` = books.id AND status='nem'";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute([$id]);
            $result = $stmt->fetchAll();
            return $result;
        }

        public function whichMemberGetBooks($id){
            $sql = "SELECT * FROM getbooks,members WHERE bookid = ? AND members.id=userid";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute([$id]);
            $result = $stmt->fetchAll();
            return $result;
        }

        public function searchText($search)
        {
            $sql = "SELECT * FROM members WHERE name LIKE ?";
            $stmt=$this->conn->prepare($sql);
            $stmt->bindValue(1, $search . '%', PDO::PARAM_STR);
            $stmt->execute();
            $result = $stmt->fetchAll();
            return $result;
        }

        public function addBook($author,$title,$isbn){

            $sql = "INSERT INTO books(author,title,isbn) VALUES ('$author','$title','$isbn')";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute();

            return $stmt;
        }

        public function updateBook($bookid,$author,$title,$isbn){

            $sql = "UPDATE `books` SET `author`=?,`title`=?,`isbn`=? WHERE `id`=?";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute([$author,$title,$isbn,$bookid]);
            return $stmt;
        }

        public function getBook($userid,$bookid){

            $sql = "INSERT INTO `getbooks`(`userid`, `bookid`, `date`, `status`) VALUES (?,?,?,?)";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute([$userid,$bookid,date("Y-m-d"),"nem"]);

            return $stmt;
        }

        public function getBookSuccess($getbookid,$rebook){
            $sql = "UPDATE `getbooks` SET `status`=? WHERE `id`=?";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute([$rebook,$getbookid]);
            return $stmt;
        }

        public function getBookTimeAdd($getbookid){
            $sql = "UPDATE `getbooks` SET `date`=? WHERE `id`=?";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute([date("Y-m-d"),$getbookid]);
            return $stmt;
        }

        public function logout($username){
            $sql = "UPDATE users SET token = ? WHERE username = ?";
            $stmt=$this->conn->prepare($sql);
            $stmt->execute(['',$username]);
            return $stmt;
        }


        
        
    }

?>