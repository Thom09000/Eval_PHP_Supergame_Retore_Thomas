<?php
class Footer{
    // ATTRIBUT
    private string $content = '';

    // CONSTRUCTEUR
    public function __construct(){}

    // GETTER / SETTER
    public function getContent(): string {
        return $this->content;
    }

    public function setContent(string $newContent): Footer {
        $this->content = $newContent;
        return $this;
    }

    // METHOD
    public function renderFooter(): string {
        return "</main>\n" .
               "<footer>\n" .
               $this->getContent() . "\n" .
               "</footer>\n" .
               "</body>\n" .
               "</html>";
    }
}
?>
