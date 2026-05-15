/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
package TiposComprobantes;

import TiposComprobantes.Bloques.CampoAdicional;
import TiposComprobantes.Bloques.DetalleProforma;
import Util.ConfigCorreo;
import java.util.List;
import javax.xml.parsers.ParserConfigurationException;
import org.w3c.dom.Document;
import org.w3c.dom.Element;

/**
 *
 * @author Yoelvys
 */
public class Proforma extends ComprobanteGeneral {

    private ConfigCorreo configCorreo;
    private String dirLogo;
    private String dirProformas;
    private String tipoEmision;
    private String razonSocial;
    private String nombreComercial;
    private String ruc;
    private String numero;
    private String dirMatriz;
    private String dirEstablecimiento;
    private String fechaEmision;
    private String razonSocialComprador;
    private String identificacionComprador;
    private String direccionComprador;
    private String notaEntrega;
    private String subTotal15;
    private String subTotal14;
    private String subTotal13;
    private String subTotal12;
    private String subTotal5;
    private String subTotal0;
    private String subTotalSinImpuesto;
    private String iva15;
    private String iva14;
    private String iva13;
    private String iva12;
    private String iva5;
    private String totalDescuento;
    private String importeTotal;
    private List<DetalleProforma> detalles;
    private List<CampoAdicional> infoAdicional;

    /**
     * @return the configCorreo
     */
    public ConfigCorreo getConfigCorreo() {
        return configCorreo;
    }

    /**
     * @param configCorreo the configCorreo to set
     */
    public void setConfigCorreo(ConfigCorreo configCorreo) {
        this.configCorreo = configCorreo;
    }

    /**
     * @return the tipoEmision
     */
    public String getTipoEmision() {
        return tipoEmision;
    }

    /**
     * @param tipoEmision the tipoEmision to set
     */
    public void setTipoEmision(String tipoEmision) {
        this.tipoEmision = tipoEmision;
    }

    /**
     * @return the razonSocial
     */
    public String getRazonSocial() {
        return razonSocial;
    }

    /**
     * @param razonSocial the razonSocial to set
     */
    public void setRazonSocial(String razonSocial) {
        this.razonSocial = razonSocial;
    }

    /**
     * @return the nombreComercial
     */
    public String getNombreComercial() {
        return nombreComercial;
    }
    
            /**
     * @return the notaEntrega
     */
    public String getNotaEntrega() {
        return notaEntrega;
    }

    /**
     * @param notaEntrega the notaEntrega to set
     */
    public void setNotaEntrega(String notaEntrega) {
        this.notaEntrega = notaEntrega;
    }

    /**
     * @param nombreComercial the nombreComercial to set
     */
    public void setNombreComercial(String nombreComercial) {
        this.nombreComercial = nombreComercial;
    }

    /**
     * @return the ruc
     */
    public String getRuc() {
        return ruc;
    }

    /**
     * @param ruc the ruc to set
     */
    public void setRuc(String ruc) {
        this.ruc = ruc;
    }

    /**
     * @return the numero
     */
    public String getNumero() {
        return numero;
    }

    /**
     * @param numero the numero to set
     */
    public void setNumero(String numero) {
        this.numero = numero;
    }

    /**
     * @return the dirMatriz
     */
    public String getDirMatriz() {
        return dirMatriz;
    }

    /**
     * @param dirMatriz the dirMatriz to set
     */
    public void setDirMatriz(String dirMatriz) {
        this.dirMatriz = dirMatriz;
    }

    /**
     * @return the dirEstablecimiento
     */
    public String getDirEstablecimiento() {
        return dirEstablecimiento;
    }

    /**
     * @param dirEstablecimiento the dirEstablecimiento to set
     */
    public void setDirEstablecimiento(String dirEstablecimiento) {
        this.dirEstablecimiento = dirEstablecimiento;
    }

    /**
     * @return the fechaEmision
     */
    public String getFechaEmision() {
        return fechaEmision;
    }

    /**
     * @param fechaEmision the fechaEmision to set
     */
    public void setFechaEmision(String fechaEmision) {
        this.fechaEmision = fechaEmision;
    }

    /**
     * @return the razonSocialComprador
     */
    public String getRazonSocialComprador() {
        return razonSocialComprador;
    }

    /**
     * @param razonSocialComprador the razonSocialComprador to set
     */
    public void setRazonSocialComprador(String razonSocialComprador) {
        this.razonSocialComprador = razonSocialComprador;
    }

    /**
     * @return the identificacionComprador
     */
    public String getIdentificacionComprador() {
        return identificacionComprador;
    }

    /**
     * @param identificacionComprador the identificacionComprador to set
     */
    public void setIdentificacionComprador(String identificacionComprador) {
        this.identificacionComprador = identificacionComprador;
    }

    /**
     * @return the direccionComprador
     */
    public String getDireccionComprador() {
        return direccionComprador;
    }

    /**
     * @param direccionComprador the direccionComprador to set
     */
    public void setDireccionComprador(String direccionComprador) {
        this.direccionComprador = direccionComprador;
    }
    
    /**
     * @return the subTotal12
     */
    public String getSubTotal15() {
        return subTotal15;
    }

    /**
     * @param subTotal15 the subTotal12 to set
     */
    public void setSubTotal15(String subTotal15) {
        this.subTotal15 = subTotal15;
    }
    
    /**
     * @return the subTotal14
     */
    public String getSubTotal14() {
        return subTotal14;
    }

    /**
     * @param subTotal14 the subTotal12 to set
     */
    public void setSubTotal14(String subTotal14) {
        this.subTotal14= subTotal14;
    }
    
        
    /**
     * @return the subTotal13
     */
    public String getSubTotal13() {
        return subTotal13;
    }

    /**
     * @param subTotal13 the subTotal12 to set
     */
    public void setSubTotal13(String subTotal13) {
        this.subTotal13= subTotal13;
    }

    /**
     * @return the subTotal12
     */
    public String getSubTotal12() {
        return subTotal12;
    }

    /**
     * @param subTotal12 the subTotal12 to set
     */
    public void setSubTotal12(String subTotal12) {
        this.subTotal12 = subTotal12;
    }
    
    
    /**
     * @return the subTotal5
     */
    public String getSubTotal5() {
        return subTotal5;
    }

    /**
     * @param subTotal5 the subTotal12 to set
     */
    public void setSubTotal5(String subTotal5) {
        this.subTotal5 = subTotal5;
    }

    /**
     * @return the subTotal0
     */
    public String getSubTotal0() {
        return subTotal0;
    }
    

    /**
     * @param subTotal0 the subTotal0 to set
     */
    public void setSubTotal0(String subTotal0) {
        this.subTotal0 = subTotal0;
    }

    /**
     * @return the iva12
     */
    public String getIva12() {
        return iva12;
    }

    /**
     * @param iva the iva to set
     */
    public void setIva12(String iva12) {
        this.iva12 = iva12;
    }
    
    
     /**
     * @return the iva15
     */
    public String getIva15() {
        return iva15;
    }

    /**
     * @param iva15 the iva to set
     */
    public void setIva15(String iva15) {
        this.iva15 = iva15;
    }
    
       /**
     * @return the iva14
     */
    public String getIva14() {
        return iva14;
    }

    /**
     * @param iva15 the iva to set
     */
    public void setIva14(String iva14) {
        this.iva14 = iva14;
    }
    
    /**
     * @return the iva13
     */
    public String getIva13() {
        return iva13;
    }

    /**
     * @param iva113 the iva to set
     */
    public void setIva13(String iva13) {
        this.iva13 = iva13;
    }
    
    /**
     * @return the iva5
     */
    public String getIva5() {
        return iva5;
    }

    /**
     * @param iva the iva to set
     */
    public void setIva5(String iva5) {
        this.iva5 = iva5;
    }

    /**
     * @return the totalDescuento
     */
    public String getTotalDescuento() {
        return totalDescuento;
    }

    /**
     * @param totalDescuento the totalDescuento to set
     */
    public void setTotalDescuento(String totalDescuento) {
        this.totalDescuento = totalDescuento;
    }

    /**
     * @return the importeTotal
     */
    public String getImporteTotal() {
        return importeTotal;
    }

    /**
     * @param importeTotal the importeTotal to set
     */
    public void setImporteTotal(String importeTotal) {
        this.importeTotal = importeTotal;
    }

    /**
     * @return the detalles
     */
    public List<DetalleProforma> getDetalles() {
        return detalles;
    }

    /**
     * @param detalles the detalles to set
     */
    public void setDetalles(List<DetalleProforma> detalles) {
        this.detalles = detalles;
    }

    /**
     * @return the infoAdicional
     */
    public List<CampoAdicional> getInfoAdicional() {
        return infoAdicional;
    }

    /**
     * @param infoAdicional the infoAdicional to set
     */
    public void setInfoAdicional(List<CampoAdicional> infoAdicional) {
        this.infoAdicional = infoAdicional;
    }

    /**
     * @return the dirLogo
     */
    public String getDirLogo() {
        return dirLogo;
    }

    /**
     * @param dirLogo the dirLogo to set
     */
    public void setDirLogo(String dirLogo) {
        this.dirLogo = dirLogo;
    }

    /**
     * @return the dirProformas
     */
    public String getDirProformas() {
        return dirProformas;
    }

    /**
     * @param dirProformas the dirProformas to set
     */
    public void setDirProformas(String dirProformas) {
        this.dirProformas = dirProformas;
    }

    /**
     * @return the subTotalSinImpuesto
     */
    public String getSubTotalSinImpuesto() {
        return subTotalSinImpuesto;
    }

    /**
     * @param subTotalSinImpuesto the subTotalSinImpuesto to set
     */
    public void setSubTotalSinImpuesto(String subTotalSinImpuesto) {
        this.subTotalSinImpuesto = subTotalSinImpuesto;
    }

}
