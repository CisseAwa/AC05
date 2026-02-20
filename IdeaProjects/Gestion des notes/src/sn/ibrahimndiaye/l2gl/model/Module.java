package sn.ibrahimndiaye.l2gl.model;

public class Module {
    private String code;
    private String libelle;
    private double coef;

    public Module(String code, String libelle, double coef){
        if (code.isBlank() || libelle.isBlank() || coef < 0) {
            throw new IllegalArgumentException("Erreur veuillez resaissir!.");
        }
        this.code=code;
        this.libelle=libelle;
        this.coef=coef;
    }
    @Override
    public String toString() {
        return "Module{" +
                "code='" + code + '\'' +
                ", libelle='" + libelle + '\'' +
                ", coef=" + coef+
                '}';
    }


    public Module(String code, String libelle) {
        this(code, libelle, 1.0);
    }
    public void afficher() {
        System.out.println(code + " - " + libelle + " (coef: " + coef+ ")"); }
    public double getCoef() {
        return coef;
    }


}
