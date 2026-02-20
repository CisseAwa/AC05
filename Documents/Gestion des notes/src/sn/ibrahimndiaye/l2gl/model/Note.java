package sn.ibrahimndiaye.l2gl.model;

public class Note {
    private Etudiant etudiant;
    private Module module;
    private double valeur;

    public Note(Etudiant e, Module m, double valeur){
        if (e == null || m==null  || (valeur < 0 || valeur > 20 )) {
            throw new IllegalArgumentException("Erreur veuillez resaissir!");
        }
        this.etudiant=e;
        this.module=m;
        this.valeur=valeur;
    }
    @Override
    public String toString() {
        return "Note{" +
                "etudiant=" + etudiant +
                ", module=" + module +
                ", valeur=" + valeur +
                ", points=" + points() +
                '}';
    }


    public Etudiant getEtudiant() {
        return etudiant;
    }


    public Module getModule() {
        return module;
    }


    public double getValeur() {
        return valeur;
    }

    public void setValeur(double valeur) {
        if (valeur < 0 || valeur > 20) {
            throw new IllegalArgumentException("La valeur doit être comprise entre 0 et 20.");
        }
        this.valeur = valeur;
    }
    public double points(){
        return valeur * module.getCoef();
    }
}
