<?php

abstract class Category {

    abstract public function getMyCategory();

}


// CLASSI FIGLIE

class Attualita extends Category {

    public function getMyCategory() {
        echo "Categoria: Attualita\n";
    }

}

class Sport extends Category {

    public function getMyCategory() {
        echo "Categoria: Sport\n";
    }

}

class Gossip extends Category {

    public function getMyCategory() {
        echo "Categoria: Gossip\n";
    }

}

class Storia extends Category {

    public function getMyCategory() {
        echo "Categoria: Storia\n";
    }

}

?>