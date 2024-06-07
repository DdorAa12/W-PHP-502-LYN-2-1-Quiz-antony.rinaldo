<?php


namespace App\Entity;


use App\Repository\HistoriqueRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity(repositoryClass: HistoriqueRepository::class)]
class Historique
{
   #[ORM\Id]
   #[ORM\GeneratedValue]
   #[ORM\Column]
   private ?int $id = null;


   #[ORM\ManyToOne(inversedBy: 'historiques')]
   #[ORM\JoinColumn(nullable: false)]
   private ?User $id_user = null;


   #[ORM\OneToOne(inversedBy: 'historique', cascade: ['persist', 'remove'])]
   #[ORM\JoinColumn(nullable: false)]
   private ?Categorie $id_categorie = null;


   #[ORM\Column(nullable: true)]
   private ?int $score = null;


   #[ORM\Column(type: Types::DATETIME_MUTABLE)]
   private ?\DateTimeInterface $timestamp = null;


   public function getId(): ?int
   {
       return $this->id;
   }


   public function getIdUser(): ?User
   {
       return $this->id_user;
   }


   public function setIdUser(?User $id_user): static
   {
       $this->id_user = $id_user;


       return $this;
   }


   public function getIdCategorie(): ?Categorie
   {
       return $this->id_categorie;
   }


   public function setIdCategorie(?Categorie $id_categorie): static
   {
       $this->id_categorie = $id_categorie;


       return $this;
   }


   public function getScore(): ?int
   {
       return $this->score;
   }


   public function setScore(?int $score): static
   {
       $this->score = $score;


       return $this;
   }


   public function getTimestamp(): ?\DateTimeInterface
   {
       return $this->timestamp;
   }


   public function setTimestamp(\DateTimeInterface $timestamp): static
   {
       $this->timestamp = $timestamp;


       return $this;
   }
}
