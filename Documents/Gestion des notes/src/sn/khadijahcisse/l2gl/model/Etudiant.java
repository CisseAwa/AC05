package sn.khadijahcisse.l2gl.model;

    public class Etudiant {
        private String matricule ;
        private String nom;
        private static int compteur = 0;
        public Etudiant(String matricule, String nom){
            if (matricule == null || matricule.isBlank()) {
                throw new IllegalArgumentException("Le matricule ne peut pas être nul ou vide.");
            }
            if (nom == null || nom.isBlank()) {
                throw new IllegalArgumentException("Le nom ne peut pas être nul ou vide.");
            }
            this.matricule=matricule;
            this.nom=nom;
            compteur++;
        }

        public String getMatricule() {
            return matricule;
        }

        public String getNom() {
            return nom;
        }

        public static int getCompteur() {
            return compteur;
        }
        @Override
        public String toString() {
            return matricule + " - " + nom;
        }
        public void setNom(String nom) {
            if (nom == null || nom.isBlank()) {
                throw new IllegalArgumentException("Le nom ne peut pas être nul ou vide.");
            }
            this.nom=nom;
        }

        public void afficher(){
            System.out.println(matricule + " - " + nom);
        }
    }


