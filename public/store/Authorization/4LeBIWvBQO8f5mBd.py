
from pathlib import Path  # core library
from num2words import num2words
import inflect
import pandas as pd  # pip install pandas
import win32com.client as win32  # pip install pywin32
import xlwings as xw  # pip install xlwings
from docxtpl import DocxTemplate  # pip install docxtpl
import time
import datetime
import random


def convert_to_pdf(doc):
    """Convert given word document to pdf"""
    word = win32.DispatchEx("Word.Application")
    new_name = doc.replace(".docx", ".pdf")
    worddoc = word.Documents.Open(doc)
    print(new_name)
    worddoc.SaveAs(new_name, FileFormat=17)    
    worddoc.Close()
    return None

def read():    
    # Conection to Excel
    wb = xw.Book.caller()
    #sht_panel = wb.sheets["PANEL"]
    sht_sales = wb.sheets["GLOBAL"]
    #read Excel file
    return sht_sales.range("A1").options(pd.DataFrame, index=False, expand="table").value

#def mkw( provider):   
def mkw(paiement):
    # Path settings
    current_dir = Path(__file__).parent
    # Path DOCX
    template_path = current_dir / "Lettre de paiement Template Original.docx"
    df = read()
    #sub_df = df[df.FOURNISSEURS == provider]
    sub_df = df[df.N_Paiement == paiement]
    sub_df["DATE"] = pd.to_datetime(sub_df["DATE"], infer_datetime_format=False)
    sub_df["DATE"] = sub_df["DATE"].dt.strftime("%d.%m.%Y")
    tva_amount= sub_df["MONTANT_TVA"].sum()
    is_amount= sub_df["AUTRE_TAXE"].sum()
    ttc_amount = sub_df["MONTANT_FACTURE"].sum()
    reduce_amount= tva_amount+is_amount
    #sub_df["AUTRE_TAXE"].sum()+sub_df["MONTANT_TVA"].sum()
    amount = sub_df["MONTANT_FACTURE"].sum()-(sub_df["AUTRE_TAXE"].sum()+sub_df["MONTANT_TVA"].sum())
    sub_df["MONTANT_FACTURE"]=sub_df.apply(lambda x: "{:,.0f}".format(x['MONTANT_FACTURE']), axis=1)
    sub_df["MONTANT_TVA"]=sub_df.apply(lambda x: "{:,.0f}".format(x['MONTANT_TVA']), axis=1)
    #sub_df["AUTRE_TAXE"]=sub_df["AUTRE_TAXE"].style.format(thousands=",")
    sub_df["AUTRE_TAXE"]=sub_df.apply(lambda x: "{:,.0f}".format(x['AUTRE_TAXE']), axis=1)
    #sub_df = sub_df.iloc[0:50,:]
    context = {
            'sales': sub_df[["REFERENCE_FACTURE","DATE","NATURE","MONTANT_FACTURE","MONTANT_TVA","AUTRE_TAXE"]].to_dict("records"),
            'provider': sub_df["FOURNISSEURS"].max().upper().replace("\'"," ").replace("\"","").replace("\n","").replace(":"," ").replace("+"," "), 
            #.replace("\t",""), #provider.replace("\'"," ").replace("\"","")
            'payment_date': datetime.date.strftime(sub_df["DATE PAIEMENT"].max(), "%d.%m.%Y"),
            'paiement_no': int(paiement),
            'bank_account': sub_df["BANK ACCOUNT"].max(),
            'bank': sub_df["BANK NAME"].max(),
            'amount_fr': num2words(amount,lang='fr').upper(),
            'amount_en': num2words(amount,lang='en').upper(),
            'ttc_amount': format(ttc_amount,',.0f'),
            'tva_amount': format(tva_amount,',.0f'),
            'is_amount':  format(is_amount,',.0f'),
            'reduce_amount': format(reduce_amount,',.0f'),
            'amount': format(amount,',.0f')
            }
    
    # Initialize template
    doc = DocxTemplate(str(template_path))
    # -- Render & Save Word Document
    output_name = current_dir /"Original/"/ f'Lettre Paiement {context["provider"].upper()} {context["paiement_no"]}.docx'
    
    doc.render(context)
    doc.save(output_name)
       
    # -- Convert to PDF [OPTIONAL]
    convert_to_pdf(str(output_name))
    #time.sleep(random.randint(1,2))

def main():
    # Conection to Excel
    wb = xw.Book.caller()
    #sht_panel = wb.sheets["PANEL"]
    sht_sales = wb.sheets["GLOBAL"]
    #context = sht_panel.range("A2").options(dict, expand="table", numbers=int).value
    df = sht_sales.range("A1").options(pd.DataFrame, index=False, expand="table").value
    #df = df.iloc[0:50,:]
    paiements = df["N_Paiement"].unique()
    for i, paiement in enumerate(paiements):
        mkw(paiement)
        print("{0} th file completed, please wait...".format(i))

    # -- Show Message Box [OPTIONAL]
    print("Work finished successfully!")


if __name__ == "__main__":
    xw.Book("BASE LETTRE FACTURES EN INSTANCE DE PAIEMENT COMPILE.xlsb").set_mock_caller()
    main()
