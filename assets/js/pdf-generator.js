// assets/js/pdf-generator.js
class PDFGenerator {
    constructor() {
        this.isGenerating = false;
        this.defaultFont = 'helvetica';
        this.primaryColor = [0, 123, 255]; // Bleu
        this.secondaryColor = [108, 117, 125]; // Gris
    }

    // Générer un PDF avec jsPDF
    async generatePDF(cvData) {
        if (this.isGenerating) {
            console.warn('Génération PDF déjà en cours...');
            return;
        }

        this.isGenerating = true;
        
        try {
            // Vérifier si jsPDF est disponible
            if (typeof jsPDF === 'undefined') {
                throw new Error('jsPDF non chargé. Ajoutez la librairie jsPDF.');
            }

            const doc = new jsPDF();
            const pageWidth = doc.internal.pageSize.getWidth();
            const margin = 20;
            const contentWidth = pageWidth - (margin * 2);
            let yPosition = margin;

            // Configuration des polices
            doc.setFont(this.defaultFont);
            doc.setFontSize(10);

            // Couleur d'accent
            doc.setDrawColor(...this.primaryColor);
            doc.setFillColor(...this.primaryColor);
            doc.setTextColor(...this.primaryColor);

            // En-tête du CV
            yPosition = this.addHeader(doc, cvData.personal, margin, yPosition, contentWidth);
            
            // Ligne séparatrice
            yPosition += 5;
            doc.setDrawColor(200, 200, 200);
            doc.line(margin, yPosition, pageWidth - margin, yPosition);
            yPosition += 10;

            // Expérience professionnelle
            if (cvData.experiences && cvData.experiences.length > 0) {
                yPosition = this.addSectionTitle(doc, 'EXPÉRIENCE PROFESSIONNELLE', margin, yPosition);
                yPosition = this.addExperiences(doc, cvData.experiences, margin, yPosition, contentWidth);
            }

            // Formation
            if (cvData.formations && cvData.formations.length > 0) {
                yPosition = this.checkPageBreak(doc, yPosition, 50);
                yPosition = this.addSectionTitle(doc, 'FORMATION', margin, yPosition);
                yPosition = this.addFormations(doc, cvData.formations, margin, yPosition, contentWidth);
            }

            // Compétences
            if (cvData.competences && cvData.competences.trim()) {
                yPosition = this.checkPageBreak(doc, yPosition, 30);
                yPosition = this.addSectionTitle(doc, 'COMPÉTENCES', margin, yPosition);
                yPosition = this.addSkills(doc, cvData.competences, margin, yPosition, contentWidth);
            }

            // Pied de page
            this.addFooter(doc, pageWidth);

            // Sauvegarder le PDF
            const fileName = `CV_${cvData.personal.nom_complet.replace(/\s+/g, '_')}.pdf`;
            doc.save(fileName);
            
            this.isGenerating = false;
            return true;

        } catch (error) {
            console.error('Erreur génération PDF:', error);
            this.isGenerating = false;
            
            // Fallback : ouvrir une nouvelle fenêtre avec le CV formaté pour impression
            this.fallbackPDFGeneration(cvData);
            return false;
        }
    }

    // En-tête du CV
    addHeader(doc, personal, margin, yPosition, contentWidth) {
        // Nom et titre
        doc.setFontSize(20);
        doc.setFont(this.defaultFont, 'bold');
        doc.setTextColor(0, 0, 0);
        doc.text(personal.nom_complet, margin, yPosition);
        
        yPosition += 8;
        doc.setFontSize(14);
        doc.setFont(this.defaultFont, 'normal');
        doc.setTextColor(...this.secondaryColor);
        doc.text(personal.titre, margin, yPosition);
        
        yPosition += 15;

        // Informations de contact
        doc.setFontSize(10);
        const contactInfo = [];
        
        if (personal.email) contactInfo.push(personal.email);
        if (personal.telephone) contactInfo.push(personal.telephone);
        if (personal.adresse) contactInfo.push(personal.adresse);
        
        if (contactInfo.length > 0) {
            const contactText = contactInfo.join(' | ');
            doc.text(contactText, margin, yPosition);
            yPosition += 8;
        }

        return yPosition;
    }

    // Titre de section
    addSectionTitle(doc, title, margin, yPosition) {
        doc.setFontSize(12);
        doc.setFont(this.defaultFont, 'bold');
        doc.setTextColor(...this.primaryColor);
        doc.text(title, margin, yPosition);
        
        // Ligne sous le titre
        doc.setDrawColor(...this.primaryColor);
        doc.line(margin, yPosition + 1, margin + 50, yPosition + 1);
        
        yPosition += 8;
        doc.setTextColor(0, 0, 0);
        return yPosition;
    }

    // Expériences professionnelles
    addExperiences(doc, experiences, margin, yPosition, contentWidth) {
        doc.setFont(this.defaultFont, 'normal');
        doc.setFontSize(10);

        experiences.forEach((exp, index) => {
            // Vérifier si on besoin d'une nouvelle page
            yPosition = this.checkPageBreak(doc, yPosition, 40);

            // Poste et entreprise
            doc.setFont(this.defaultFont, 'bold');
            let text = `${exp.poste}`;
            if (exp.entreprise) {
                text += ` - ${exp.entreprise}`;
            }
            doc.text(text, margin, yPosition);
            yPosition += 5;

            // Période
            doc.setFont(this.defaultFont, 'italic');
            doc.setTextColor(...this.secondaryColor);
            if (exp.periode) {
                doc.text(exp.periode, margin, yPosition);
                yPosition += 5;
            }

            // Description
            doc.setFont(this.defaultFont, 'normal');
            doc.setTextColor(0, 0, 0);
            if (exp.description) {
                const descriptionLines = doc.splitTextToSize(exp.description, contentWidth);
                doc.text(descriptionLines, margin, yPosition);
                yPosition += (descriptionLines.length * 5) + 8;
            } else {
                yPosition += 8;
            }

            // Séparateur entre les expériences (sauf pour la dernière)
            if (index < experiences.length - 1) {
                doc.setDrawColor(240, 240, 240);
                doc.line(margin, yPosition - 4, margin + contentWidth, yPosition - 4);
            }
        });

        return yPosition;
    }

    // Formations
    addFormations(doc, formations, margin, yPosition, contentWidth) {
        doc.setFont(this.defaultFont, 'normal');
        doc.setFontSize(10);

        formations.forEach((formation, index) => {
            yPosition = this.checkPageBreak(doc, yPosition, 30);

            // Diplôme
            doc.setFont(this.defaultFont, 'bold');
            doc.text(formation.diplome, margin, yPosition);
            yPosition += 5;

            // Établissement et année
            doc.setFont(this.defaultFont, 'normal');
            let infoText = formation.etablissement || '';
            if (formation.annee) {
                if (infoText) infoText += ' - ';
                infoText += formation.annee;
            }
            
            if (infoText) {
                doc.setTextColor(...this.secondaryColor);
                doc.text(infoText, margin, yPosition);
                doc.setTextColor(0, 0, 0);
                yPosition += 8;
            } else {
                yPosition += 5;
            }

            // Séparateur
            if (index < formations.length - 1) {
                doc.setDrawColor(240, 240, 240);
                doc.line(margin, yPosition - 2, margin + 30, yPosition - 2);
                yPosition += 5;
            }
        });

        return yPosition;
    }

    // Compétences
    addSkills(doc, skillsText, margin, yPosition, contentWidth) {
        doc.setFont(this.defaultFont, 'normal');
        doc.setFontSize(10);

        const skills = skillsText.split('\n').filter(skill => skill.trim());
        const skillsPerLine = 3;
        const skillWidth = contentWidth / skillsPerLine;
        
        skills.forEach((skill, index) => {
            if (index % skillsPerLine === 0) {
                yPosition = this.checkPageBreak(doc, yPosition, 15);
            }

            const xPosition = margin + (index % skillsPerLine) * skillWidth;
            
            // Encadré pour la compétence
            doc.setFillColor(248, 249, 250);
            doc.roundedRect(xPosition, yPosition - 4, skillWidth - 5, 8, 2, 2, 'F');
            
            doc.setDrawColor(200, 200, 200);
            doc.roundedRect(xPosition, yPosition - 4, skillWidth - 5, 8, 2, 2, 'D');
            
            // Texte de la compétence
            doc.setTextColor(0, 0, 0);
            const truncatedSkill = skill.length > 15 ? skill.substring(0, 15) + '...' : skill;
            doc.text(truncatedSkill, xPosition + 3, yPosition + 1);

            // Nouvelle ligne après skillsPerLine compétences
            if ((index + 1) % skillsPerLine === 0) {
                yPosition += 12;
            }
        });

        // Si on n'est pas sur une nouvelle ligne, avancer
        if (skills.length % skillsPerLine !== 0) {
            yPosition += 12;
        }

        return yPosition;
    }

    // Vérifier et ajouter une nouvelle page si nécessaire
    checkPageBreak(doc, currentY, requiredSpace) {
        const pageHeight = doc.internal.pageSize.getHeight();
        const marginBottom = 20;

        if (currentY + requiredSpace > pageHeight - marginBottom) {
            doc.addPage();
            return 20; // Retour en haut de la nouvelle page
        }
        return currentY;
    }

    // Pied de page
    addFooter(doc, pageWidth) {
        const pageHeight = doc.internal.pageSize.getHeight();
        
        doc.setFontSize(8);
        doc.setTextColor(150, 150, 150);
        doc.setFont(this.defaultFont, 'italic');
        
        const footerText = 'CV généré avec CréateurCV - ' + new Date().toLocaleDateString('fr-FR');
        const textWidth = doc.getTextWidth(footerText);
        
        doc.text(footerText, (pageWidth - textWidth) / 2, pageHeight - 10);
    }

    // Méthode de fallback si jsPDF n'est pas disponible
    fallbackPDFGeneration(cvData) {
        // Créer une nouvelle fenêtre avec le CV formaté pour impression
        const printWindow = window.open('', '_blank');
        const printContent = this.generatePrintableHTML(cvData);
        
        printWindow.document.write(printContent);
        printWindow.document.close();
        
        // Attendre que le contenu soit chargé puis déclencher l'impression
        printWindow.onload = function() {
            printWindow.print();
            // printWindow.close(); // Optionnel : fermer après impression
        };
    }

    // Générer le HTML pour l'impression
    generatePrintableHTML(cvData) {
        return `
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CV - ${cvData.personal.nom_complet}</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0;
            padding: 20px;
            color: #333;
            line-height: 1.4;
        }
        .cv-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .name {
            font-size: 28px;
            font-weight: bold;
            margin: 0;
            color: #007bff;
        }
        .title {
            font-size: 18px;
            color: #666;
            margin: 5px 0;
        }
        .contact-info {
            font-size: 14px;
            color: #666;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #007bff;
            border-bottom: 1px solid #007bff;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
        .experience-item, .formation-item {
            margin-bottom: 15px;
        }
        .job-title {
            font-weight: bold;
            margin: 0;
        }
        .company, .school {
            color: #666;
            margin: 2px 0;
        }
        .period {
            color: #999;
            font-style: italic;
        }
        .description {
            margin: 5px 0;
        }
        .skills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .skill {
            background: #f8f9fa;
            padding: 4px 8px;
            border-radius: 4px;
            border: 1px solid #dee2e6;
        }
        @media print {
            body { padding: 0; }
            .cv-container { max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="cv-container">
        <div class="header">
            <h1 class="name">${cvData.personal.nom_complet}</h1>
            <div class="title">${cvData.personal.titre}</div>
            <div class="contact-info">
                ${cvData.personal.email ? `${cvData.personal.email} | ` : ''}
                ${cvData.personal.telephone ? `${cvData.personal.telephone} | ` : ''}
                ${cvData.personal.adresse || ''}
            </div>
        </div>

        ${cvData.experiences && cvData.experiences.length > 0 ? `
        <div class="section">
            <div class="section-title">EXPÉRIENCE PROFESSIONNELLE</div>
            ${cvData.experiences.map(exp => `
                <div class="experience-item">
                    <div class="job-title">${exp.poste}</div>
                    <div class="company">${exp.entreprise} ${exp.periode ? '| ' + exp.periode : ''}</div>
                    <div class="description">${exp.description || ''}</div>
                </div>
            `).join('')}
        </div>
        ` : ''}

        ${cvData.formations && cvData.formations.length > 0 ? `
        <div class="section">
            <div class="section-title">FORMATION</div>
            ${cvData.formations.map(form => `
                <div class="formation-item">
                    <div class="job-title">${form.diplome}</div>
                    <div class="school">${form.etablissement} ${form.annee ? '| ' + form.annee : ''}</div>
                </div>
            `).join('')}
        </div>
        ` : ''}

        ${cvData.competences ? `
        <div class="section">
            <div class="section-title">COMPÉTENCES</div>
            <div class="skills">
                ${cvData.competences.split('\n').filter(skill => skill.trim()).map(skill => `
                    <div class="skill">${skill.trim()}</div>
                `).join('')}
            </div>
        </div>
        ` : ''}
    </div>

    <script>
        // Impression automatique
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>`;
    }

    // Méthode pour générer un PDF avec HTML2PDF (alternative)
    async generatePDFWithHTML2PDF(cvData) {
        try {
            if (typeof html2pdf === 'undefined') {
                throw new Error('html2pdf non chargé');
            }

            const element = document.getElementById('cv-preview');
            if (!element) {
                throw new Error('Élément CV non trouvé');
            }

            const opt = {
                margin: 10,
                filename: `CV_${cvData.personal.nom_complet.replace(/\s+/g, '_')}.pdf`,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            await html2pdf().set(opt).from(element).save();
            return true;

        } catch (error) {
            console.error('Erreur html2pdf:', error);
            return this.generatePDF(cvData); // Retour à la méthode principale
        }
    }
}

// Instance globale
const pdfGenerator = new PDFGenerator();

// Fonctions globales pour l'utilisation
window.generatePDF = function(cvData) {
    return pdfGenerator.generatePDF(cvData);
};

window.generatePDFWithHTML = function(cvData) {
    return pdfGenerator.generatePDFWithHTML2PDF(cvData);
};

// Export pour les modules ES6
if (typeof module !== 'undefined' && module.exports) {
    module.exports = PDFGenerator;
}