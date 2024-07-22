import pdfMake from 'pdfmake/build/pdfmake';
import pdfFonts from 'pdfmake/build/vfs_fonts';
pdfMake.vfs = pdfFonts.pdfMake.vfs;

export function printToPDF(title, content, fileName, images): void {
    pdfMake.fonts = {
      'Roboto' : {
        normal: 'Roboto-Regular.ttf',
        bold: 'Roboto-Medium.ttf',
        italics: 'Roboto-Italic.ttf',
        bolditalics: 'Roboto-Italic.ttf'
      },
      'Times' : {
        normal: 'Times-Regular.ttf',
        bold: 'Times-Medium.ttf',
        italics: 'Times-Italic.ttf',
        bolditalics: 'Times-Italic.ttf'
      }
    }

    var LogoAngelot = images.imageLogoAngelot;
    var LogoAngelotPartenaire = images.imageLogoAngelotPartenaire;
    
    var docDefinition = {
      pageSize: 'A4',
      content: [
        {
            image: LogoAngelotPartenaire,
            fit: [50, 50],
            margin: [410, 0, 0, 0],
        },
        {
            image: LogoAngelot,
            fit: [50, 50],
            margin: [10, -42, 0, 0],
        },
        {
          text: title,
          bold: true,
          fontSize: 20,
          alignment: 'center',
          decoration: 'underline',
          margin: [0, 30, 0, 0]
        },
        {
          columns: [
            content
          ]         
        }
      ],
      defaultStyle: {
        font: 'Roboto'
      },
      styles: {
        filledRow: {
          fillColor: 'cyan'
        }
      }
    }
    var pdfObj = pdfMake.createPdf(docDefinition); 
    pdfObj.download(fileName);
}
